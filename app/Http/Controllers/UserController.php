<?php

namespace App\Http\Controllers;

use App\Enums\CardState;
use App\Enums\Department;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\User;
use App\Models\Board;
use App\Traits\Attachable;
use App\Http\Requests\UserRequest;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Optix\Media\MediaUploader;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use Attachable;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::orderByDesc('id')->paginate(15);

        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $genders = Gender::getValues();

        return view ('user.create', compact('genders'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        $user = new User($request->validated());

        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()->route('users.index')->withStatus('User was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        $cards = Card::select(
                'cards.id',
                'cards.payeeable_type',
                'cards.payeeable_id',
                'cards.chart_of_account_id',
                'cards.responsibility_center_id',
                'cards.voucher_id',
                'cards.reference_number',
                'cards.obligation_number',
                'cards.amount',
                'cards.state',
                'task_user.task_id',
                'board_card.board_id')
            ->join('card_task', 'card_task.card_id', '=', 'cards.id')
            ->join('task_user', 'task_user.task_id', '=', 'card_task.task_id')
            ->join('users', 'users.id', '=', 'task_user.user_id')
            ->join('board_card', 'board_card.card_id', '=', 'cards.id')
            ->where('users.id', $user->id)
            ->where('cards.state', CardState::INPROGRESS)
            ->get();

        return view('user.show', compact('user', 'cards'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        $genders = Gender::getValues();

        return view('user.edit', compact('user', 'genders'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequest $request, User $user)
    {
        $user->fill(collect($request->validated())->except('password')->toArray());

        if($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.show', compact('user'))->withStatus('User was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->withStatus('User was deleted!');
    }

    public function profile(Request $request)
    {
        $user = $request->user();

        $genders = Gender::getValues();

        return view('user.profile', compact('user', 'genders'));
    }
    
    public function profileUpdate(Request $request)
    {
        Validator::make($request->all(), [
            'name' => ['bail', 'required'],
            'email' => ['bail', 'required', 'email', 'unique:users,email,' . auth()->user()->id],
            'gender' => ['bail', 'required'],
            'active' => ['bail', 'required'],
            'contact_number' => ['required', 'digits_between:11,13']
        ])->validate();

        $user = auth()->user();

        $user->name = $request->name;

        $user->email = $request->email;

        $user->contact_number = $request->contact_number;

        $user->gender = $request->gender;

        $user->active = $request->active;

        $user->save();
        
        if($request->hasFile('photo')) {
            $file = $request->file('photo');
        
            $media = MediaUploader::fromFile($file)->upload();
        
            $profilePhoto = $user->profilePhoto()->first();

            if($profilePhoto) $user->detachMedia($profilePhoto);

            $user->attachMedia($media, 'profile-photo');

            $user->attachMedia($media, 'thumbnails');
        }

        return redirect()->route('dashboard')->withStatus('Profile was updated.');
    }

    public function attachRole(User $user)
    {
        $roles = Role::all('id', 'name');

        return view('user.attach.role', compact('user', 'roles'));
    }

    public function attachRoleStore(Request $request, User $user) {
        $role = Role::find($request->role);
        $user->assignRole($role);

        return redirect()->route(($request->submit === 'Add' ? 'users.show' : 'users.attachRole'), compact('user'))->withStatus('Role was attached to the user.');
    }

    public function detachRole(User $user, Role $role)
    {
        $user->removeRole($role);

        return redirect()->route('users.show', compact('user'))->withStatus('Role was detached to the user.');
    }

    public function attachBoard(User $user)
    {
        $boards = Board::query();

        if ($user->hasAnyRole([UserRole::BUDGET_ADMIN, UserRole::BUDGET_OFFICER])) {
            $boards->where('department', Department::BUDGET);
        }

        if ($user->hasAnyRole([UserRole::ACCOUNTING_ADMIN, UserRole::ACCOUNTING_OFFICER])) {
            $boards->where('department', Department::ACCOUNTING);
        }

        if ($user->hasAnyRole([UserRole::TREASURY_ADMIN, UserRole::TREASURY_OFFICER])) {
            $boards->where('department', Department::TREASURY);
        }

        $boards = $boards->get(['id', 'name']);

        return view('user.attach.board', compact('user', 'boards'));
    }

    public function attachBoardStore(Request $request, User $user) {
        $this->attach($request, $user, 'Board');

        return redirect()->route(($request->submit === 'Add' ? 'users.show' : 'users.attachBoard'), compact('user'))->withStatus('Board was attached to the user.');
    }

    public function detachBoard(User $user, Board $board)
    {
        $this->detach($user, $board);

        return redirect()->route('users.show', compact('user'))->withStatus('Board was detached to the user.');
    }
}
