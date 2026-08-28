@extends('layouts.app', ['title' => 'Users & permissions | Migastl', 'heading' => 'Users & permissions', 'subtitle' => 'Manage access to asset operations.'])
@section('content')
    <div class="two-col">
        <section class="panel span-4">
            <div class="panel-head">
                <div>
                    <h2>Add team member</h2>
                    <p>New users become available as asset holders.</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="POST" action="{{ route('users.store') }}">@csrf<label>Name</label><input name="name"
                        required><label>Email</label><input name="email" type="email" required><label>Role</label><select
                        name="role">
                        <option value="viewer">Viewer</option>
                        <option value="storekeeper">Storekeeper</option>
                        <option value="manager">Manager</option>
                        <option value="admin">Admin</option>
                    </select><label>Password</label><input name="password" type="password" minlength="8" required><button
                        class="button form-submit">Create user</button></form>
            </div>
        </section>
        <section class="panel span-8">
            <div class="panel-head">
                <div>
                    <h2>Team directory</h2>
                    <p>{{ $users->count() }} users with system access.</p>
                </div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>@foreach($users as $user)
                        <tr>
                            <td class="asset-name">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge assigned">{{ ucfirst($user->role) }}</span></td>
                    </tr>@endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection