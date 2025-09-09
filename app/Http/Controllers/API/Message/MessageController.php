<?php

namespace App\Http\Controllers\API\Message;

use App\Events\MessageCustomEvent;
use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\BlockUser;
use App\Models\User;
use App\Traits\apiresponse;
use App\Traits\blockusercheck;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Namu\WireChat\Enums\MessageType;
use Namu\WireChat\Events\MessageCreated;
use Namu\WireChat\Events\NotifyParticipant;

class MessageController extends Controller
{
    use apiresponse;
    use blockusercheck;

    /**
     * Get Conversations
     * @return \Illuminate\Http\Response
     */
    public function getConversations(Request $request)
    {
        // Get the authenticated user
        $user = auth()->user();

        $conversations = $user->conversations()
            ->with([
                'participants' => function ($query) {
                    $query->where('participantable_id', '!=', auth()->id())
                        ->select('participantable_type', 'participantable_id', 'conversation_id')
                        ->with('participantable:id,name,avatar');
                },
                'lastMessage'
            ])
            ->select('wire_conversations.id')
            ->get();

        // Transform the conversations
        $conversations->transform(function ($conversation) {
            $isReadByAuth = $conversation->readBy($conversation->authParticipant ?? auth()->user()) || $conversation->id == request()->input('selectedConversationId');
            $conversation->readable = $isReadByAuth ? true : false;
            unset($conversation->authParticipant);
            unset($conversation->pivot);
            return $conversation;
        });

        // Return response
        return $this->success([
            'conversations' => $conversations,
        ], "Private conversations fetched successfully", 200);
    }

    /**
     * Send Message
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function sendMessage(Request $request)
    {
        $mediaMimes    = config('wirechat.attachments.media_mimes', []);
        $fileMimes     = config('wirechat.attachments.file_mimes', []);
        $maxUploadSize = max(
            config('wirechat.attachments.media_max_upload_size', 1024),
            config('wirechat.attachments.file_max_upload_size', 1024)
        );

        $validation = Validator::make($request->all(), [
            'to_user_id' => ['required', 'exists:users,id'],
            'message'    => ['required_without:files', 'string'],
            'files'      => [
                'required_without:message',
                'nullable',
                'array',
                'max:10',
            ],

            'files.*'    => [
                'file',
                'required_without:message',
                'mimes:' . implode(',', array_merge($mediaMimes, $fileMimes)),
                'max:' . $maxUploadSize,
            ],
        ]);

        if ($validation->fails()) {
            return $this->error([], $validation->errors(), 422);
        }

        DB::beginTransaction();
        try {
            // Blocked User Check // User blocked check
            if ($this->checkUserBlocked($request->to_user_id)) {
                return $this->error([], "This user is blocked.", 403);
            } elseif ($this->checkBlockedMe($request->to_user_id)) {
                return $this->error([], "This user has blocked you.", 403);
            }

            $formUser = auth()->user();
            $toUser   = User::find($request->to_user_id);
            if (! $toUser || $formUser->id === $toUser->id) {
                return $this->error([], "Invalid recipient", 404);
            }

            $conversation = null;

            $conversation = $formUser->conversations()
                ->whereHas('participants', function ($query) use ($toUser) {
                    $query->where('participantable_id', $toUser->id);
                })
                ->first();
            // Reset conversation_read_at for all other participants
            $conversation->participants()
                ->where('participantable_id', '!=', $formUser->id)
                ->where('participantable_type', get_class($formUser))
                ->whereNull('exited_at')
                ->update(['conversation_read_at' => null]);

            if (! $conversation) {
                $conversation = $formUser->createConversationWith($toUser);
            }

            if (! $conversation->participants->contains('participantable_id', $toUser->id)) {
                $conversation->addParticipant($toUser);
            }
            $chat = $conversation->messages()->create([
                'sendable_type' => get_class($formUser),
                'sendable_id'   => $formUser->id,
                'type'          => MessageType::ATTACHMENT,
            ]);

            // Handle file or text message
            if ($request->hasFile('files') && count($request->file('files')) > 0) {
                foreach ($request->file('files') as $file) {
                    $extension = $file->getClientOriginalExtension();
                    $size      = $file->getSize();
                    $path      = Helper::fileUpload($file, 'chat/files', auth()->user()->name . time() . $extension);

                    $chat->attachment()->create([
                        'file_path'     => $path,
                        'file_name'     => basename($path),
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type'     => $file->getClientMimeType(),
                        'url'           => Storage::url($path),
                        'type'          => $extension,
                        'size'          => $size,
                    ]);
                }
            } else {
                $chat = $conversation->messages()->create([
                    'body'          => $request->message,
                    'sendable_type' => get_class($formUser),
                    'sendable_id'   => $formUser->id,
                    'type'          => MessageType::TEXT,
                ]);
            }

            // Broadcast events after successful message creation
            broadcast(new MessageCustomEvent($chat, auth()->id()))->toOthers();
            broadcast(new MessageCreated($chat));
            $participant = $chat->conversation->participant($toUser);
            broadcast(new NotifyParticipant($participant, $chat))->toOthers();

            DB::commit();

            return $this->success(['message' => $chat], "Message sent successfully", 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 500);
        }
    }

    


    /**
     * Get users Conversation
     * @param User $user
     * @return \Illuminate\Http\Response
     */
    public function getUserConversation(User $user)
    {
        // Check my conversation or not
        if ($user->id == auth()->user()->id) {
            return $this->error([], "You can't get your own conversation", 403);
        }
        if (! $user) {
            return $this->error([], "User not found", 404);
        }

        $otherUser = $user;
        // Get the conversation between the authenticated user and the other user
        $conversation = auth()->user()->conversations()
            ->whereHas('participants', function ($query) use ($otherUser) {
                $query->where('participantable_id', $otherUser->id);
            })
            ->with([
                // Only eager load the other user in participants
                'participants' => function ($query) {
                    $query->where('participantable_id', '!=', auth()->id())
                        ->select('participantable_type', 'participantable_id', 'conversation_id')
                        ->with('participantable:id,name,avatar');
                },
                'messages'     => function ($query) {
                    $query->with('attachment');
                },
            ])
            ->select('wire_conversations.id')
            ->first();
        if (! $conversation) {
            return $this->error([], "Conversation not found", 404);
        }
        // Mark conversation as read
        $conversation->markAsRead();

        // Format messages
        $messages = $conversation->messages->map(function ($message) {
            $message->isMe = $message->sendable_id == auth()->id();
            return $message;
        });

        $conversation->setRelation('messages', $messages);
        unset($conversation->pivot);

        return $this->success([
            'conversations' => $conversation,
            'youblocked'    => $this->checkUserBlocked($user->id),
            'blockedyou'    => $this->checkBlockedMe($user->id),
        ], "Conversations fetched successfully", 200);
    }

    /**
     * Block or unblock a user in a conversation
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function covesationBlock(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'blocked_user_id' => 'required|integer|exists:users,id',
        ]);

        if ($validation->fails()) {
            return $this->error([], $validation->errors(), 422);
        }

        $authUser = auth()->user();

        if ($authUser->id == $request->blocked_user_id) {
            return $this->error([], 'You cannot block yourself.', 422);
        }

        $alreadyBlocked = BlockUser::where('user_id', $authUser->id)
            ->where('blocked_user_id', $request->blocked_user_id)
            ->first();

        if ($alreadyBlocked) {
            $alreadyBlocked->delete();
            return $this->success([], 'User unblocked', 200);
        }

        $block = BlockUser::create([
            'user_id'         => $authUser->id,
            'blocked_user_id' => $request->blocked_user_id,
            'created_at'      => now(),
        ]);

        return $this->success($block, 'User blocked successfully.', 200);
    }

    /**
     * Create a new conversation between current user and another user
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function createCovesation(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'user_id' => 'required|integer',
        ]);

        if ($validation->fails()) {
            return $this->error([], $validation->errors(), 422);
        }

        $otherUser = User::find($request->user_id);
        if (! $otherUser) {
            return $this->error([], 'User Not found!', 422);
        }

        $auth         = auth()->user();
        $conversation = $auth->createConversationWith($otherUser); // Pass the model, not ID

        return $this->success([
            'conversation' => $conversation,
            'user'         => $otherUser,
        ], 'Conversation Created Successfully', 200);
    }

    /**
     * Search for users when creating a new chat or adding members to a group.
     * Customize the search logic to limit results, such as restricting to friends or eligible users only.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchUsers(Request $request)
    {
        // Validate the request to ensure 'query' exists
        $validation = Validator::make($request->all(), [
            'query' => 'required|string',
        ]);

        if ($validation->fails()) {
            return $this->error([], $validation->errors(), 422); // Validation error
        }

        $searchQuery = $request->input('query');

        $user = new User();

        $users = $user->searchChatables($searchQuery);

        return $this->success([
            'users' => $users->select('id', 'name', 'avatar'),
        ], "Users fetched successfully", 200);
    }
}
