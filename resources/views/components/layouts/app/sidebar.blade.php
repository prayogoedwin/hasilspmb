            <aside :class="{ 'w-full md:w-64': sidebarOpen, 'w-0 md:w-16 hidden md:block': !sidebarOpen }"
                class="bg-sidebar text-sidebar-foreground border-r border-gray-200 dark:border-gray-700 sidebar-transition overflow-hidden">
                <!-- Sidebar Content -->
                <div class="h-full flex flex-col">
                    <!-- Sidebar Menu -->
                    <nav class="flex-1 overflow-y-auto custom-scrollbar py-4">
                        <ul class="space-y-1 px-2">
                            <x-layouts.sidebar-link href="{{ route('dashboard') }}" icon='fas-house'
                                :active="request()->routeIs('dashboard*')">Dashboard</x-layouts.sidebar-link>

                            @if (
                                auth()->user()->hasPermission('view-users') ||
                                    auth()->user()->hasPermission('view-roles') ||
                                    auth()->user()->hasPermission('view-permissions')
                            )
                                <x-layouts.sidebar-two-level-link-parent title="User Management" icon="fas-users"
                                    :active="request()->routeIs('users*') || request()->routeIs('roles*') || request()->routeIs('permissions*')">
                                    @if (auth()->user()->hasPermission('view-users'))
                                        <x-layouts.sidebar-two-level-link href="{{ route('users.index') }}" icon='fas-user'
                                            :active="request()->routeIs('users*')">Users</x-layouts.sidebar-two-level-link>
                                    @endif
                                    @if (auth()->user()->hasPermission('view-roles'))
                                        <x-layouts.sidebar-two-level-link href="{{ route('roles.index') }}" icon='fas-shield'
                                            :active="request()->routeIs('roles*')">Roles</x-layouts.sidebar-two-level-link>
                                    @endif
                                    @if (auth()->user()->hasPermission('view-permissions'))
                                        <x-layouts.sidebar-two-level-link href="{{ route('permissions.index') }}" icon='fas-key'
                                            :active="request()->routeIs('permissions*')">Permissions</x-layouts.sidebar-two-level-link>
                                    @endif
                                </x-layouts.sidebar-two-level-link-parent>
                            @endif

                            @if (auth()->user()->hasPermission('view-pelaksanaan-spmb'))
                                <x-layouts.sidebar-link href="{{ route('pelaksanaan-spmb.index') }}" icon='fas-chart-column'
                                    :active="request()->routeIs('pelaksanaan-spmb*')">Pelaksanaan SPMB</x-layouts.sidebar-link>
                            @endif
                        </ul>
                    </nav>
                </div>
            </aside>
