<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen User') }}
        </h2>
    </x-slot>

    <x-container size="lg">

        <x-card padding="p-6">
            <x-card.header>
                <div>
                    <x-card.title>Daftar User</x-card.title>
                    <x-card.description>Kelola pengguna aplikasi</x-card.description>
                </div>

                <x-button.create data-modal-target="create_modal">Tambah User</x-button.create>
            </x-card.header>


            <x-card.body>
                <x-table>
                    <x-table.thead>
                        <x-table.th>#</x-table.th>
                        <x-table.th>Nama</x-table.th>
                        <x-table.th>Email</x-table.th>
                        <x-table.th>Role</x-table.th>
                        <x-table.th>Terdaftar</x-table.th>
                        <x-table.th align="center">Aksi</x-table.th>
                    </x-table.thead>

                    <x-table.tbody>
                        @forelse ($users as $user)
                            <x-table.tr>
                                <x-table.td>{{ $users->firstItem() + $loop->index }}</x-table.td>
                                <x-table.td>{{ $user->name }}</x-table.td>
                                <x-table.td>{{ $user->email }}</x-table.td>
                                <x-table.td>
                                    @if ($user->role === 'admin')
                                        <x-badge variant="danger">Administrator</x-badge>
                                    @else
                                        <x-badge variant="success">User</x-badge>
                                    @endif
                                </x-table.td>
                                <x-table.td>{{ $user->created_at->diffForHumans() }}</x-table.td>
                                <x-table.td actions="true">
                                    <x-button.edit
                                        data-modal-target="edit_modal"
                                        data-fill-name="{{ $user->name }}"
                                        data-fill-email="{{ $user->email }}"
                                        data-fill-role="{{ $user->role }}"
                                        data-form-action=""
                                    >
                                    Edit
                                    </x-button.edit>
                                </x-table.td>
                            </x-table.tr>
                        @empty
                            <x-table.tr>
                                <x-table.td colspan="6">
                                    <x-alert type="warning" align="center">
                                        Belum ada user terdaftar,. Klik tombol "Tambah User" untuk membuat user baru.
                                    </x-alert>
                                </x-table.td>
                            </x-table.tr>
                        @endforelse
                    </x-table.tbody>
                </x-table>
            </x-card.body>

        </x-card>



    </x-container>



    // Modal Create User
    <x-custom-modal id="create_modal" maxWidth="md">
        <x-modal.header id="create_header" title="Tambah User Baru" />

        <form action="{{ route('users.store') }}" method="POST">

            <x-modal.body class="space-y-4">
                <div>
                    <x-input-label for="name" :value="__('Nama Lengkap')" class="mb-1.5" />
                    <x-text-input id="name" type="text" name="name" class="w-full"/>
                    <x-input-error :messages="$errors->createUser->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" class="mb-1.5" />
                    <x-text-input id="email" type="email" name="email" class="w-full"/>
                    <x-input-error :messages="$errors->createUser->get('email')" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Password')" class="mb-1.5" />
                    <x-text-input id="password" type="password" name="password" class="w-full"/>
                    <x-input-error :messages="$errors->createUser->get('password')" />
                </div>

                <div>
                    <x-input-label for="role" :value="__('Role')" class="mb-1.5" />
                    <x-select-input id="role" name="role" class="w-full">
                        <option value="" selected disabled>Pilih Role</option>
                        <option value="user">User</option>
                        <option value="admin">Administrator</option>
                    </x-select-input>
                    <x-input-error :messages="$errors->createUser->get('role')" />
                </div>
            </x-modal.body>

            <x-modal.footer>
                <x-button type="button" variant="secondary" data-modal-close>Batal</x-button>
                <x-button type="submit" variant="primary">Simpan</x-button>
            </x-modal.footer>
        </form>
    </x-custom-modal>

    // Modal Edit User
    <x-custom-modal id="edit_modal" maxWidth="md">
        <x-modal.header id="edit_header" title="Tambah User Baru" />

        <form action="" method="POST">
            @method('put')
            <x-modal.body class="space-y-4">
                <div>
                    <x-input-label for="name" :value="__('Nama Lengkap')" class="mb-1.5" />
                    <x-text-input id="name" type="text" name="name" class="w-full"/>
                    <x-input-error :messages="$errors->editUser->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" class="mb-1.5" />
                    <x-text-input id="email" type="email" name="email" class="w-full"/>
                    <x-input-error :messages="$errors->editUser->get('email')" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Password')" class="mb-1.5" />
                    <x-text-input id="password" type="password" name="password" class="w-full"/>
                    <x-input-error :messages="$errors->editUser->get('password')" />
                </div>

                <div>
                    <x-input-label for="role" :value="__('Role')" class="mb-1.5" />
                    <x-select-input id="role" name="role" class="w-full">
                        <option value="" selected disabled>Pilih Role</option>
                        <option value="user">User</option>
                        <option value="admin">Administrator</option>
                    </x-select-input>
                    <x-input-error :messages="$errors->editUser->get('role')" />
                </div>
            </x-modal.body>

            <x-modal.footer>
                <x-button type="button" variant="secondary" data-modal-close>Batal</x-button>
                <x-button type="submit" variant="primary">Simpan</x-button>
            </x-modal.footer>
        </form>
    </x-custom-modal>

</x-app-layout>
