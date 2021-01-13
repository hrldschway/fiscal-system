<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Models\User;
use App\Models\Role;
use App\Models\Board;
use App\Traits\Attachable;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
        return view('user.show', compact('user'));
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

        return view('user.profile', compact('user'));
    }

    public function attachRole(User $user)
    {
        $roles = Role::all('id', 'name');

        return view('user.attach.role', compact('user', 'roles'));
    }

    public function attachRoleStore(Request $request, User $user) {
        $this->attach($request, $user, 'Role');

        return redirect()->route(($request->submit === 'Add' ? 'users.show' : 'users.attachRole'), compact('user'))->withStatus('Role was attached to the user.');
    }

    public function detachRole(User $user, Role $role)
    {
        $this->detach($user, $role);

        return redirect()->route('users.show', compact('user'))->withStatus('Role was detached to the user.');
    }


    // Attach Board

    public function attachBoard(User $user)
    {
        $boards = Board::all('id', 'name');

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
