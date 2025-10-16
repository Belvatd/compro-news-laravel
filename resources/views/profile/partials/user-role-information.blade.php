<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('User Role Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Your current role and permissions in the system.') }}
        </p>
    </header>

    <div class="mt-6 space-y-6">
        <!-- Current Role Display -->
        <div>
            <x-input-label for="current_role" :value="__('Current Role')" />
            <div class="mt-1 block w-full">
                @php
                    $roleColors = [
                        'admin' => 'bg-red-100 text-red-800 border-red-200',
                        'editor' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                        'user' => 'bg-green-100 text-green-800 border-green-200'
                    ];
                    $roleNames = [
                        'admin' => 'Administrator',
                        'editor' => 'Editor',
                        'user' => 'Regular User'
                    ];
                @endphp

                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border {{ $roleColors[$user->role] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                    {{ $roleNames[$user->role] ?? ucfirst($user->role) }}
                </span>
            </div>
        </div>

        <!-- Role Permissions -->
        <div>
            <x-input-label for="permissions" :value="__('Permissions')" />
            <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                @if($user->role === 'admin')
                    <ul class="list-disc list-inside space-y-1">
                        <li>Full access to admin dashboard</li>
                        <li>Manage all users and change roles</li>
                        <li>Create, edit, and delete news articles</li>
                        <li>Access all system features</li>
                    </ul>
                @elseif($user->role === 'editor')
                    <ul class="list-disc list-inside space-y-1">
                        <li>Create and edit news articles</li>
                        <li>Manage own articles</li>
                        <li>Access news management features</li>
                    </ul>
                @else
                    <ul class="list-disc list-inside space-y-1">
                        <li>Read news articles</li>
                        <li>View public content</li>
                        <li>Update own profile</li>
                    </ul>
                @endif
            </div>
        </div>

        <!-- Admin Role Management (Only visible to admins when viewing other users) -->
        @if(auth()->user()->isAdmin() && request()->routeIs('admin.users.show'))
            <div class="border-t pt-6">
                <h3 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">
                    {{ __('Change User Role') }}
                </h3>

                <form method="post" action="{{ route('admin.users.updateRole', $user) }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div>
                        <x-input-label for="role" :value="__('Select New Role')" />
                        <select id="role" name="role"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Regular User</option>
                            <option value="editor" {{ $user->role === 'editor' ? 'selected' : '' }}>Editor</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('role')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Update Role') }}</x-primary-button>

                        @if (session('role-updated'))
                            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                                class="text-sm text-green-600 dark:text-green-400">{{ __('Role updated successfully.') }}</p>
                        @endif
                    </div>
                </form>
            </div>
        @endif

        <!-- Warning for regular users -->
        @if($user->role === 'user' && auth()->id() === $user->id_user)
            <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            Need higher privileges? Contact an administrator to upgrade your role to Editor or Admin.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>