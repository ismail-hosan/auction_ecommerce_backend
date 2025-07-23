<?php

    public function sendMessage(Request $request)
    {
        $mediaMimes = config('wirechat.attachments.media_mimes', []);
        $fileMimes = config('wirechat.attachments.file_mimes', []);
        $maxUploadSize = max(
            config('wirechat.attachments.media_max_upload_size', 1024),
            config('wirechat.attachments.file_max_upload_size', 1024)
        );

        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'exists:users,id'],
            'message' => ['required_without:file', 'string'],
            'file' => [
                'required_without:message',
                'file',
                'mimes:' . implode(',', array_merge($mediaMimes, $fileMimes)),
                'max:' . $maxUploadSize,
            ],
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        DB::beginTransaction();
        try {
            $formUser = auth()->user();
            $toUser = User::find($request->user_id);

            if (!$toUser || $formUser->id === $toUser->id) {
                return $this->error([], "Invalid recipient", 404);
            }

            $conversation = null;


            $conversation = $formUser->conversations()
                ->whereHas('participants', function ($query) use ($toUser) {
                    $query->where('participantable_id', $toUser->id);
                })
                ->first();

            if (!$conversation) {
                $conversation = $formUser->createConversationWith($toUser);
//                $conversation->save();
            }

            if (!$conversation->participants->contains('participantable_id', $toUser->id)) {
                $conversation->addParticipant($toUser);
            }


            // Handle file or text message
            if ($request->hasFile('file') && $request->file('file')->isValid()) {
                $file = $request->file('file');
                $extension = $file->getClientOriginalExtension();
                $size = $file->getSize();
                $path = uploadImage($file, 'chat');

                $chat = $conversation->messages()->create([
                    'sendable_type' => get_class($formUser),
                    'sendable_id' => $formUser->id,
                    'type' => MessageType::ATTACHMENT,
                ]);

                $chat->attachment()->create([
                    'file_path' => $path,
                    'file_name' => basename($path),
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'url' => Storage::url($path),
                    'type' => $extension,
                    'size' => $size,
                ]);
            } else {
                $chat = $conversation->messages()->create([
                    'body' => $request->message,
                    'sendable_type' => get_class($formUser),
                    'sendable_id' => $formUser->id,
                    'type' => MessageType::TEXT,
                ]);
            }

            broadcast(new MessageCreated($chat));
            $participant = $chat->conversation->participant($toUser);
            if ($participant) {
                broadcast(new NotifyParticipant($participant, $chat));
            }


            $chat->conversation->load([
                'messages' => fn ($q) => $q->with('attachment')->latest()->limit(1),
                'participants.participantable'
            ]);
//            dd($conversation);

            DB::commit();
            return $this->success($chat, "Message sent successfully", 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 500);
        }
    }
