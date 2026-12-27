<?php

namespace App\Http\Controllers;

use App\Events\NewPrivateMessage;
use App\Http\Requests\StoreChatMessageRequest;
use App\Http\Resources\PrivateMessageResource;
use App\Models\PrivateMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PrivateMessageController extends Controller
{
    /**
     * Only ever the conversation of the signed in visitor with the given one.
     */
    public function index(Request $request, User $user): AnonymousResourceCollection
    {
        return PrivateMessageResource::collection(
            PrivateMessage::between($request->user(), $user)->with('sender')->latest('id')->cursorPaginate(50),
        );
    }

    public function store(StoreChatMessageRequest $request, User $user): PrivateMessageResource
    {
        abort_if($user->is($request->user()), 422, 'Sebe písať nemôžeš.');
        abort_if($user->last_seen_at === null, 422, 'Používateľ už z chatu odišiel.');

        $message = PrivateMessage::create([
            ...$request->validated(),
            'sender_id' => $request->user()->id,
            'recipient_id' => $user->id,
        ]);

        broadcast(new NewPrivateMessage($message))->toOthers();

        return new PrivateMessageResource($message);
    }
}
