<?php

namespace App\Http\Controllers;

use App\Actions\Children\SwitchChild;
use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Makes one of the user's children the current child and opens that child's dashboard.
 * Only a child the account is an active member of can be chosen.
 */
class CurrentChildController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ChildProfile $child, SwitchChild $switchChild): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $switchChild->handle($user, $child);

        return redirect()->route('dashboard');
    }
}
