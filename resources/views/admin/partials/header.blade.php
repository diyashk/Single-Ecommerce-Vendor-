@php
    $authUser = auth()->user();
    $avatarUrl = $authUser->avatar
        ? asset('storage/' . $authUser->avatar)
        : asset('admin-assets/images/user/owner.jpg');
    $pageTitle = trim($__env->yieldContent('title')) ?: 'Dashboard';
@endphp

<header class="sticky top-0 z-999 flex w-full border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-black">
  <style>
    [x-cloak] { display: none !important; }
  </style>
  <div class="flex w-full items-center justify-between gap-3 px-4 py-3">
    <!-- Left: Toggle + Breadcrumb -->
    <div class="flex min-w-0 items-center gap-3">
      <button
        x-on:click="sidebarToggle = !sidebarToggle"
        aria-label="sidebar toggler"
        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-300 dark:hover:bg-gray-800 lg:hidden transition-colors"
      >
        <svg class="w-6 h-6" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M2 6C2 5.44772 2.44772 5 3 5H21C21.5523 5 22 5.44772 22 6C22 6.55228 21.5523 7 21 7H3C2.44772 7 2 6.55228 2 6ZM2 12C2 11.4477 2.44772 11 3 11H15C15.5523 11 16 11.4477 16 12C16 12.5523 15.5523 13 15 13H3C2.44772 13 2 12.5523 2 12ZM3 17C2.44772 17 2 17.4477 2 18C2 18.5523 2.44772 19 3 19H21C21.5523 19 22 18.5523 22 18C22 17.4477 21.5523 17 21 17H3Z" fill="currentColor"/>
        </svg>
      </button>

      <!-- Breadcrumb -->
      <nav class="hidden min-w-0 items-center lg:block">
        <ol class="flex items-center gap-2 text-sm">
          <li>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center text-gray-400 dark:text-gray-500 transition-colors">
              <svg class="w-5 h-5" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 4C3 3.44772 3.44772 3 4 3H16C16.5523 3 17 3.44772 17 4V16C17 16.5523 16.5523 17 16 17H4C3.44772 17 3 16.5523 3 16V4Z" fill="currentColor" opacity="0.35"/>
              </svg>
            </a>
          </li>
          <li class="text-gray-300 dark:text-gray-500">/</li>
          <li class="truncate font-medium text-gray-700 dark:text-gray-300">{{ $pageTitle }}</li>
        </ol>
      </nav>
    </div>

    <!-- Center: Search -->
    <div class="hidden min-w-0 flex-1 px-4 lg:block">
      <div class="flex justify-center">
        <div class="relative w-full max-w-md">
          <svg class="pointer-events-none absolute left-4 top-1/2 w-5 h-5 -translate-y-1/2 text-gray-400 dark:text-gray-500" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.125 3.75C5.70875 3.75 3.75 5.70875 3.75 8.125C3.75 10.5412 5.70875 12.5 8.125 12.5C10.5412 12.5 12.5 10.5412 12.5 8.125C12.5 5.70875 10.5412 3.75 8.125 3.75ZM2.25 8.125C2.25 4.88081 4.88081 2.25 8.125 2.25C11.3692 2.25 14 4.88081 14 8.125C14 9.42721 13.5743 10.6295 12.851 11.6045L17.2482 16.0018C17.5411 16.2947 17.5411 16.7696 17.2482 17.0625C16.9553 17.3554 16.4805 17.3554 16.1876 17.0625L11.7903 12.6652C10.8154 13.3885 9.61318 13.8142 8.31105 13.8142C5.06685 13.8142 2.43605 11.1834 2.43605 7.93919L2.25 8.125Z" fill="currentColor"/>
          </svg>
          <input
            type="text"
            id="search-input"
            placeholder="Search orders, products, customers..."
            class="h-11 w-full rounded-full border border-gray-200 bg-gray-50 pl-11 pr-4 text-sm text-gray-700 placeholder:text-gray-400 shadow-sm focus:border-brand-500 focus:ring-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white dark:placeholder:text-gray-400"
          />
        </div>
      </div>
    </div>

    <!-- Right: Actions -->
    <div class="flex shrink-0 items-center gap-1.5">
      <!-- Dark Mode Toggle -->
      <button
        x-on:click="darkMode = !darkMode"
        aria-label="dark mode toggler"
        class="relative flex h-11 w-11 items-center justify-center rounded-xl text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white transition-colors"
      >
        <span x-show="!darkMode" class="absolute flex items-center justify-center" x-cloak>
          <svg class="w-5 h-5" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.25 2.5c.414 0 .75.336.75.75v1.5a.75.75 0 0 1-1.5 0v-1.5a.75.75 0 0 1 .75-.75zM19.52 4.985a.75.75 0 0 1 0 1.06l-1.06 1.061a.75.75 0 0 1-1.06-1.06l1.06-1.061a.75.75 0 0 1 1.06 0zM4.48 4.985a.75.75 0 0 1 1.06 0l1.061 1.06a.75.75 0 1 1-1.06 1.061l-1.061-1.06a.75.75 0 0 1 0-1.06zM12 8.25a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5zM12 6a6 6 0 1 1 0 12 6 6 0 0 1 0-12zM2.5 11.25a.75.75 0 0 0 0 1.5H4a.75.75 0 0 0 0-1.5H2.5zm17.5 0a.75.75 0 0 0 0 1.5h1.5a.75.75 0 0 0 0-1.5H20zM6.343 16.955a.75.75 0 0 1 1.06-1.06l1.062 1.06a.75.75 0 0 1-1.061 1.061l-1.06-1.06zm10.192-1.06 1.061 1.06a.75.75 0 1 1-1.06 1.061l-1.062-1.06a.75.75 0 0 1 1.06-1.061zM11.25 20.75a.75.75 0 0 1 1.5 0v1.5a.75.75 0 0 1-1.5 0v-1.5z" fill="currentColor"/>
          </svg>
        </span>
        <span x-show="darkMode" class="absolute flex items-center justify-center" x-cloak>
          <svg class="w-5 h-5" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C11.5858 2 11.25 2.33579 11.25 2.75V4.25C11.25 4.66421 11.5858 5 12 5C12.4142 5 12.75 4.66421 12.75 4.25V2.75C12.75 2.33579 12.4142 2 12 2ZM18.3639 5.63604C18.069 5.34112 17.5942 5.34112 17.2993 5.63604L16.2071 6.72825C15.9122 7.02317 15.9122 7.49805 16.2071 7.79297C16.502 8.08788 16.9769 8.08788 17.2718 7.79297L18.364 6.70075C18.6589 6.40583 18.6589 5.93096 18.3639 5.63604ZM2.75 12C2.75 11.5858 3.08579 11.25 3.5 11.25H5C5.41421 11.25 5.75 11.5858 5.75 12C5.75 12.4142 5.41421 12.75 5 12.75H3.5C3.08579 12.75 2.75 12.4142 2.75 12ZM18.25 12C18.25 11.5858 18.5858 11.25 19 11.25H20.5C20.9142 11.25 21.25 11.5858 21.25 12C21.25 12.4142 20.9142 12.75 20.5 12.75H19C18.5858 12.75 18.25 12.4142 18.25 12ZM5.63604 5.63604C5.34112 5.93096 5.34112 6.40583 5.63604 6.70075L6.72825 7.79297C7.02317 8.08788 7.49805 8.08788 7.79297 7.79297C8.08788 7.49805 8.08788 7.02317 7.79297 6.72825L6.70075 5.63604C6.40583 5.34112 5.93096 5.34112 5.63604 5.63604ZM16.2071 17.8787C16.502 17.5838 16.502 17.1089 16.2071 16.814C15.9122 16.5191 15.4373 16.5191 15.1424 16.814L14.0502 17.9062C13.7552 18.2011 13.7552 18.676 14.0502 18.9709C14.3451 19.2658 14.82 19.2658 15.1149 18.9709L16.2071 17.8787ZM8.48528 12C8.48528 10.0589 10.0589 8.48528 12 8.48528C13.9411 8.48528 15.5147 10.0589 15.5147 12C15.5147 13.9411 13.9411 15.5147 12 15.5147C10.0589 15.5147 8.48528 13.9411 8.48528 12ZM12 7.48528C9.50577 7.48528 7.48528 9.50577 7.48528 12C7.48528 14.4942 9.50577 16.5147 12 16.5147C14.4942 16.5147 16.5147 14.4942 16.5147 12C16.5147 9.50577 14.4942 7.48528 12 7.48528ZM12 19C11.5858 19 11.25 19.3358 11.25 19.75V21.25C11.25 21.6642 11.5858 22 12 22C12.4142 22 12.75 21.6642 12.75 21.25V19.75C12.75 19.3358 12.4142 19 12 19ZM5.63604 18.364C5.93096 18.6589 6.40583 18.6589 6.70075 18.364L7.79297 17.2718C8.08788 16.9769 8.08788 16.502 7.79297 16.2071C7.49805 15.9122 7.02317 15.9122 6.72825 16.2071L5.63604 17.2993C5.34112 17.5942 5.34112 18.069 5.63604 18.364Z" fill="currentColor"/>
          </svg>
        </span>
      </button>

      <!-- Notification Dropdown -->
      <div x-data="{ notificationOpen: false }" x-on:click.outside="notificationOpen = false" class="relative">
        <button
          x-on:click="notificationOpen = !notificationOpen"
          aria-label="notification toggler"
          class="relative flex h-11 w-11 items-center justify-center rounded-xl text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white transition-colors"
        >
          <svg class="w-5 h-5" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.9965 2.50621C8.81648 2.50621 6.2545 5.06819 6.2545 8.2482V10.3587C6.2545 10.9218 6.12889 11.4773 5.88708 11.9869L5.00106 13.8998C4.47331 15.0061 4.74466 16.3148 5.65234 17.1092C6.83757 18.1387 8.49529 18.5686 10.1182 18.6993C10.3786 18.7205 10.6006 18.9159 10.6559 19.1714C10.9147 20.364 11.9845 21.2017 13.2465 21.2017H13.2467C14.5108 21.2005 15.5845 20.3607 15.8419 19.1646C15.8963 18.9141 16.1162 18.7216 16.3757 18.7005C18.002 18.573 19.6637 18.1451 20.8522 17.1186C21.7623 16.3269 22.0364 15.0195 21.5094 13.9142L20.6337 12.0225C20.3946 11.5162 20.2706 10.9645 20.2706 10.4056V8.2482C20.2706 5.06819 17.7086 2.50621 14.5286 2.50621H11.9965Z" fill="currentColor" opacity="0.4"/>
          </svg>
          <span class="absolute right-2.5 top-0.5 flex h-2 w-2 rounded-full bg-brand-500"></span>
        </button>

        <div
          x-show="notificationOpen"
          x-transition:enter="transition ease-out duration-300"
          x-transition:enter-start="opacity-0"
          x-transition:enter-end="opacity-100"
          x-cloak
          class="absolute right-0 z-999 mt-4 w-[350px] overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-lg dark:border-gray-800 dark:bg-black"
          style="max-width: calc(100vw - 24px);"
        >
          <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-800">
            <h5 class="text-base font-semibold text-gray-800 dark:text-white/90">Notifications</h5>
            <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-500 dark:bg-brand-500/15">New</span>
          </div>
          <ul class="flex flex-col divide-y divide-gray-100 overflow-y-auto dark:divide-gray-800" style="max-height: min(400px, 70vh);">
            <li>
              <a href="{{ route('admin.orders.index') }}" class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                  <svg class="w-5 h-5 fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 10.75V13.2L5.65 14.5C5.9 14.7 6.05 15.05 6.05 15.35V17C6.05 17.55 6.5 18 7.05 18H16.95C17.5 18 17.95 17.55 17.95 17V15.35C17.95 15.05 18.1 14.7 18.35 14.5L20 13.2V10.75C20 9.5 18.95 8.5 17.7 8.5H17.5L16.5 4.5H7.5L6.5 8.5H6.3C5.05 8.5 4 9.5 4 10.75ZM12 15.5C10.35 15.5 9 14.15 9 12.5C9 10.85 10.35 9.5 12 9.5C13.65 9.5 15 10.85 15 12.5C15 14.15 13.65 15.5 12 15.5Z" fill="currentColor"/></svg>
                </div>
                <div class="flex-1" style="min-width: 0; overflow-wrap: anywhere;">
                  <p class="text-sm font-medium text-gray-800 dark:text-white/90">New order received</p>
                  <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Review and confirm new orders.</p>
                  <span class="mt-1 block text-xs text-gray-400 dark:text-gray-500">2 min ago</span>
                </div>
                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-500" title="Unread"></span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.customers.index') }}" class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15">
                  <svg class="w-5 h-5 fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm-7 8a7 7 0 0 1 14 0v1H5v-1z" fill="currentColor"/></svg>
                </div>
                <div class="flex-1" style="min-width: 0; overflow-wrap: anywhere;">
                  <p class="text-sm font-medium text-gray-800 dark:text-white/90">Customer management</p>
                  <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Search and manage your customers.</p>
                  <span class="mt-1 block text-xs text-gray-400 dark:text-gray-500">1 day ago</span>
                </div>
                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-500" title="Unread"></span>
              </a>
            </li>
          </ul>
          <div class="border-t border-gray-200 px-5 py-3 text-center dark:border-gray-800">
            <a href="#" class="text-sm font-medium text-brand-500 hover:text-brand-600">View all notifications</a>
          </div>
        </div>
      </div>

      <!-- Profile Dropdown (far right) -->
      <div x-data="{ profileOpen: false }" x-on:click.outside="profileOpen = false" class="relative">
        <button
          x-on:click="profileOpen = !profileOpen"
          aria-label="user toggler"
          class="flex items-center gap-3 rounded-full border border-gray-200 bg-white p-1 pr-2 hover:bg-gray-50 dark:border-gray-800 dark:bg-black dark:hover:bg-gray-800 transition-colors"
        >
          <img class="h-4 w-9 rounded-full border-2 border-brand-500 object-cover" src="{{ $avatarUrl }}" alt="{{ $authUser->name }}" />
          <span class="hidden text-left lg:block">
            <span class="block max-w-[140px] truncate text-sm font-semibold text-gray-800 dark:text-white/90">{{ $authUser->name }}</span>
            <span class="block text-xs text-gray-500 dark:text-gray-500">{{ ucfirst($authUser->role) }}</span>
          </span>
          <svg class="hidden w-4 h-4 text-gray-400 lg:block" width="16" height="16" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1.3335 1.83325L6.00016 6.49992L10.6668 1.83325" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>

        <div
          x-show="profileOpen"
          x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0"
          x-transition:enter-end="opacity-100"
          x-cloak
          class="absolute right-0 mt-3 w-[260px] overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-lg dark:border-gray-800 dark:bg-black"
        >
          <div class="flex items-center gap-3 border-b border-gray-200 px-4 py-4 dark:border-gray-800">
            <img class="h-10 w-10 rounded-full object-cover" src="{{ $avatarUrl }}" alt="{{ $authUser->name }}" />
            <span class="min-w-0">
              <span class="block truncate text-sm font-semibold text-gray-800 dark:text-white/90">{{ $authUser->name }}</span>
              <span class="block truncate text-xs text-gray-500 dark:text-gray-500">{{ $authUser->email }}</span>
            </span>
          </div>

          <div class="p-2">
            <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800 transition-colors">
              <svg class="w-5 h-5 fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm-7 8a7 7 0 0 1 14 0v1H5v-1z" fill="currentColor"/></svg>
              My Profile
            </a>
            <a href="{{ route('admin.settings') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800 transition-colors">
              <svg class="w-5 h-5 fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.2 3.8c.4-1.1 2-1.1 2.4 0l.56 1.53c.11.3.39.5.71.55.3.05.58-.06.8-.27l1.18-1.06c.85-.77 2.16.19 1.8 1.25l-.5 1.5c-.11.32-.06.67.13.94.19.27.5.43.84.43h1.62c1.13 0 1.65 1.51.72 2.1l-1.26.81c-.3.19-.44.54-.37.88.06.34.29.61.6.77l1.45.72c1 .5.4 1.9-.82 1.9h-1.61c-.34 0-.63.17-.83.43-.2.27-.25.63-.14.95l.5 1.5c.37 1.06-.93 2.03-1.8 1.25l-1.18-1.06c-.21-.2-.5-.32-.8-.27-.32.05-.6.25-.7.54l-.56 1.53c-.4 1.1-2 1.1-2.4 0l-.57-1.53c-.11-.3-.39-.5-.7-.54-.32-.05-.6.06-.8.27l-1.18 1.06c-.86.77-2.16-.2-1.8-1.25l.5-1.5c.09-.3.05-.66-.13-.93-.2-.27-.5-.43-.85-.43H4.55c-1.13 0-1.65-1.5-.72-2.1l1.26-.8c.3-.2.45-.54.37-.88-.06-.34-.29-.61-.6-.77l-1.45-.73c-1-.5-.4-1.9.82-1.9h1.61c.34 0 .63-.17.83-.43.2-.27.25-.63.14-.95l-.5-1.5c-.37-1.06.93-2.03 1.8-1.25l1.18 1.06c.21.2.5.32.8.27.32.05.6.25.7.54l.56 1.53zM12 14.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" fill="currentColor"/></svg>
              Settings
            </a>
            <a href="{{ route('admin.profile') }}#password" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800 transition-colors">
              <svg class="w-5 h-5 fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 10V7a5 5 0 0 1 10 0v3h1a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-9a1 1 0 0 1 1-1h1zm2 0h6V7a3 3 0 0 0-6 0v3z" fill="currentColor"/></svg>
              Change Password
            </a>

            <div class="mt-2 mb-2 border-t border-gray-200"></div>

            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-error-600 hover:bg-gray-100 dark:text-error-500 dark:hover:bg-gray-800 transition-colors">
                <svg class="w-5 h-5 fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.5 4.5C8.08579 4.5 7.75 4.83579 7.75 5.25V18.75C7.75 19.1642 8.08579 19.5 8.5 19.5H19.5C19.9142 19.5 20.25 19.1642 20.25 18.75V5.25C20.25 4.83579 19.9142 4.5 19.5 4.5H8.5ZM5.25 5.25C5.25 3.59264 6.59264 2.25 8.25 2.25H19.75C20.2142 2.25 20.6589 2.4244 20.9853 2.71612C21.3038 3.0009 21.5 3.39677 21.5 3.83333V20.1667C21.5 21.1796 20.6796 22 19.6667 22H8.33333C7.32031 22 6.5 21.1797 6.5 20.1667V19.5H4.75C3.50736 19.5 2.5 18.4926 2.5 17.25V6.75C2.5 5.50736 3.50736 4.5 4.75 4.5H5.25ZM6.5 7.5V16.5H4.75C4.33579 16.5 4 16.1642 4 15.75V8.25C4 7.83579 4.33579 7.5 4.75 7.5H6.5ZM10.5 12C10.5 11.5858 10.8358 11.25 11.25 11.25H14.4393L13.7197 10.5303C13.4268 10.2374 13.4268 9.76256 13.7197 9.46967C14.0126 9.17678 14.4874 9.17678 14.7803 9.46967L16.7803 11.4697C17.0732 11.7626 17.0732 12.2374 16.7803 12.5303L14.7803 14.5303C14.4874 14.8232 14.0126 14.8232 13.7197 14.5303C13.4268 14.2374 13.4268 13.7626 13.7197 13.4697L14.4393 12.75H11.25C10.8358 12.75 10.5 12.4142 10.5 12Z" fill="currentColor"/></svg>
                Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
