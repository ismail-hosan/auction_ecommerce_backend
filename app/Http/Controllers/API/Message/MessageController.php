<?php

namespace App\Http\Controllers\API\Message;

use App\Models\User;
use App\Helper\Helper;
use App\Models\BlockUser;
use App\Traits\apiresponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\blockusercheck;
use App\Events\MessageCustomEvent;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Namu\WireChat\Events\MessageCreated;
use Illuminate\Support\Facades\Validator;
use Namu\WireChat\Events\NotifyParticipant;

class MessageController extends Controller
{
    use apiresponse;
    use blockusercheck;

    /**
     * Get Conversations
     * @return \Illuminate\Http\Response
     */
    public function getConversations()
    {
        // Get the authenticated user
        $user = auth()->user();

        // Fetch all conversations of the authenticated user with participants and last messages
        $conversations = $user->conversations()->with([
            'participants' => function ($query) {
                $query->where('participantable_id', '!=', auth()->id())->select('participantable_type', 'participantable_id', 'conversation_id') // Exclude the authenticated user
                    ->with('participantable:id,name,avatar');
            },
            'lastMessage',
        ])->select('wire_conversations.id')->get();

        $conversations->transform(function ($conversation) {
            $isReadByAuth           = $conversation->readBy($conversation->authParticipant ?? auth()->user()) || $conversation->id == request()->input('selectedConversationId');
            $conversation->readable = $isReadByAuth ? true : false;
            unset($conversation->authParticipant);
            unset($conversation->pivot);
            return $conversation;
        });

        // Return the conversations with the readable status
        return $this->success([
            'conversations' => $conversations,
        ], "Conversations fetched successfully", 200);
    }

    /**
     * Send Message
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function sendMessage(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'to_user_id' => 'required|exists:users,id',
            'message'    => 'required_without:file|string',
            'file'       => 'required_without:message|file|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        if ($validation->fails()) {
            return $this->error([], $validation->errors(), 422); // Use 422 for validation errors
        }

        DB::beginTransaction();
        try {
            // Blocked User Check // User blocked check
            if ($this->checkUserBlocked($request->to_user_id)) {
                return $this->error([], "This user is blocked.", 403);
            } elseif ($this->checkBlockedMe($request->to_user_id)) {
                return $this->error([], "This user has blocked you.", 403);
            }

            $auth      = auth()->user();
            $recipient = User::where('id', $request->to_user_id)
                ->where('id', '!=', $auth->id) // Prevent sending messages to self
                ->where('status', 'active')    // Ensure user is active
                ->first();

            if (! $recipient) {
                return $this->error([], 'Recipient not found', 404);
            }
            // if ($recipient->type !== 'seller') {
            //     return $this->error([], 'You can only create conversation with seller', 422);
            // }

            $sendMessage = $request->message;
            if ($request->hasFile('file') && $request->file('file')->isValid() && $request->message == null) {
                $rand        = Str::random(6);
                $sendMessage = Helper::fileUpload($request->file('file'), 'message', "User-" . $auth->user . "-" . $rand . "-" . time());
            }

            // Use the sendMessageTo method from the Chatable trait
            $message = $auth->sendMessageTo($recipient, $sendMessage);

            // Broadcast events after successful message creation
            broadcast(new MessageCustomEvent($message,auth()->id()))->toOthers();
            broadcast(new MessageCreated($message));
            broadcast(new NotifyParticipant($message->conversation->participant($recipient), $message));

            DB::commit();

            return $this->success(['message' => $message], "Message sent successfully", 200);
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
                'messages',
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
        if ($otherUser->type !== 'seller') {
            return $this->error([], 'You can only create conversation with seller', 422);
        }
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
