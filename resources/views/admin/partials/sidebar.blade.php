<aside
  :class="sidebarToggle ? 'translate-x-0 lg:w-[90px]' : '-translate-x-full'"
  class="sidebar fixed left-0 top-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-hidden border-r border-gray-200 bg-white px-5 dark:border-gray-800 dark:bg-black lg:static lg:translate-x-0"
>
  <!-- SIDEBAR HEADER -->
  <div
    :class="sidebarToggle ? 'justify-center' : 'justify-between'"
    class="flex items-center gap-2 pt-8 sidebar-header pb-7"
  >
    <a href="{{ route('admin.dashboard') }}"
       class="flex items-center"
       :class="sidebarToggle ? 'lg:justify-center' : ''">
      <span class="logo flex items-center gap-2.5" :class="sidebarToggle ? 'lg:hidden' : ''">
        
        <span class="text-xl font-bold tracking-tight text-gray-800 dark:text-white/90">
          TechSpot <span class="text-brand-500">Admin</span>
        </span>
      </span>

      <img
        class="logo-icon"
        :class="sidebarToggle ? 'lg:block' : 'hidden'"
        src="{{ asset('admin-assets/images/logo/logo-icon.svg') }}"
        alt="TechSpot Admin"
      />
    </a>
  </div>
  <!-- SIDEBAR HEADER -->

  <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
    <!-- Sidebar Menu -->
    <nav>
      <!-- Menu Group -->
      <div>
        <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
          <span
            class="menu-group-title"
            :class="sidebarToggle ? 'lg:hidden' : ''"
          >
            MENU
          </span>

          <svg
            :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
            class="mx-auto fill-current menu-group-icon"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
              fill=""
            />
          </svg>
        </h3>

        <ul class="flex flex-col gap-4 mb-6">
          @php
              $isDashboard = request()->routeIs('admin.dashboard');
              $isCategories = request()->routeIs('admin.categories.*');
              $isBrands = request()->routeIs('admin.brands.*');
              $isProducts = request()->routeIs('admin.products.*');
              $isOrders = request()->routeIs('admin.orders.*');
              $isCustomers = request()->routeIs('admin.customers.*');
              $isReviews = request()->routeIs('admin.reviews.*');
              $isProfile = request()->routeIs('admin.profile*');
              $isSettings = request()->routeIs('admin.settings*');
          @endphp

          <!-- Menu Item Dashboard -->
          <li>
            <a
              href="{{ route('admin.dashboard') }}"
              class="menu-item group {{ $isDashboard ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isDashboard ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z"
                  fill=""
                />
              </svg>

              <span
                class="menu-item-text"
                :class="sidebarToggle ? 'lg:hidden' : ''"
              >
                Dashboard
              </span>
            </a>
          </li>
          <!-- Menu Item Dashboard -->

          <!-- Menu Item Categories -->
          <li>
            <a
              href="{{ route('admin.categories.index') }}"
              class="menu-item group {{ $isCategories ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isCategories ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M3.25 5.5C3.25 4.25736 4.25736 3.25 5.5 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V18.5C20.75 19.7426 19.7426 20.75 18.5 20.75H5.5C4.25736 20.75 3.25 19.7426 3.25 18.5V5.5ZM5.5 4.75C5.08579 4.75 4.75 5.08579 4.75 5.5V8.58325L19.25 8.58325V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H5.5ZM19.25 10.0833H15.416V13.9165H19.25V10.0833ZM13.916 10.0833L10.083 10.0833V13.9165L13.916 13.9165V10.0833ZM8.58301 10.0833H4.75V13.9165H8.58301V10.0833ZM4.75 18.5V15.4165H8.58301V19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5ZM10.083 19.25V15.4165L13.916 15.4165V19.25H10.083ZM15.416 19.25V15.4165H19.25V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15.416Z"
                  fill=""
                />
              </svg>

              <span
                class="menu-item-text"
                :class="sidebarToggle ? 'lg:hidden' : ''"
              >
                Categories
              </span>
            </a>
          </li>
          <!-- Menu Item Categories -->

          <!-- Menu Item Brands -->
          <li>
            <a
              href="{{ route('admin.brands.index') }}"
              class="menu-item group {{ $isBrands ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isBrands ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M5.25 3.75C4.25736 3.75 3.5 4.50736 3.5 5.5V8.5C3.5 9.49264 4.25736 10.25 5.25 10.25H18.75C19.7426 10.25 20.5 9.49264 20.5 8.5V5.5C20.5 4.50736 19.7426 3.75 18.75 3.75H5.25ZM2 5.5C2 3.67157 3.47157 2.25 5.25 2.25H18.75C20.5284 2.25 22 3.67157 22 5.5V8.5C22 10.3284 20.5284 11.75 18.75 11.75H5.25C3.47157 11.75 2 10.3284 2 8.5V5.5ZM5.25 13.75C4.25736 13.75 3.5 14.5074 3.5 15.5V18.5C3.5 19.4926 4.25736 20.25 5.25 20.25H18.75C19.7426 20.25 20.5 19.4926 20.5 18.5V15.5C20.5 14.5074 19.7426 13.75 18.75 13.75H5.25ZM2 15.5C2 13.6716 3.47157 12.25 5.25 12.25H18.75C20.5284 12.25 22 13.6716 22 15.5V18.5C22 20.3284 20.5284 21.75 18.75 21.75H5.25C3.47157 21.75 2 20.3284 2 18.5V15.5ZM7.25 6.5C7.25 5.94772 7.69772 5.5 8.25 5.5H15.75C16.3023 5.5 16.75 5.94772 16.75 6.5C16.75 7.05228 16.3023 7.5 15.75 7.5H8.25C7.69772 7.5 7.25 7.05228 7.25 6.5ZM7.25 16.5C7.25 15.9477 7.69772 15.5 8.25 15.5H15.75C16.3023 15.5 16.75 15.9477 16.75 16.5C16.75 17.0523 16.3023 17.5 15.75 17.5H8.25C7.69772 17.5 7.25 17.0523 7.25 16.5Z"
                  fill=""
                />
              </svg>

              <span
                class="menu-item-text"
                :class="sidebarToggle ? 'lg:hidden' : ''"
              >
                Brands
              </span>
            </a>
          </li>
          <!-- Menu Item Brands -->

          <!-- Menu Item Products -->
          <li>
            <a
              href="{{ route('admin.products.index') }}"
              class="menu-item group {{ $isProducts ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isProducts ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M11.665 3.75618C11.8762 3.65061 12.1247 3.65061 12.3358 3.75618L18.7807 6.97853L12.3358 10.2009C12.1247 10.3064 11.8762 10.3064 11.665 10.2009L5.22014 6.97853L11.665 3.75618ZM4.29297 8.19199V16.0946C4.29297 16.3787 4.45347 16.6384 4.70757 16.7654L11.25 20.0365V11.6512C11.1631 11.6205 11.0777 11.5843 10.9942 11.5425L4.29297 8.19199ZM12.75 20.037L19.2933 16.7654C19.5474 16.6384 19.7079 16.3787 19.7079 16.0946V8.19199L13.0066 11.5425C12.9229 11.5844 12.8372 11.6207 12.75 11.6515V20.037ZM13.0066 2.41453C12.3732 2.09783 11.6277 2.09783 10.9942 2.41453L4.03676 5.89316C3.27449 6.27429 2.79297 7.05339 2.79297 7.90563V16.0946C2.79297 16.9468 3.27448 17.7259 4.03676 18.1071L10.9942 21.5857L11.3296 20.9149L10.9942 21.5857C11.6277 21.9024 12.3732 21.9024 13.0066 21.5857L19.9641 18.1071C20.7264 17.7259 21.2079 16.9468 21.2079 16.0946V7.90563C21.2079 7.05339 20.7264 6.27429 19.9641 5.89316L13.0066 2.41453Z"
                  fill=""
                />
              </svg>

              <span
                class="menu-item-text"
                :class="sidebarToggle ? 'lg:hidden' : ''"
              >
                Products
              </span>
            </a>
          </li>
          <!-- Menu Item Products -->

          <!-- Menu Item Orders -->
          <li>
            <a
              href="{{ route('admin.orders.index') }}"
              class="menu-item group {{ $isOrders ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isOrders ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M7.0613 5.25C7.02596 5.42082 7.00732 5.59803 7.00732 5.77957V18.2204C7.00732 18.4963 7.05238 18.7666 7.13971 19.0261C7.23227 19.3023 7.33624 19.5127 7.44459 19.674C7.50125 19.7581 7.55998 19.8335 7.59147 19.8727C7.61183 19.8979 7.63531 19.9184 7.64909 19.9299L7.6611 19.9385C7.74844 19.998 7.87359 20 8.01079 20V18.5C7.87359 18.5 7.74844 18.5 7.74844 18.5L7.74844 18.5L7.74844 18.5C7.74845 18.5 7.74845 18.5 7.75459 18.4959C7.75459 18.4959 7.75955 18.4918 7.76763 18.4807C7.78101 18.4628 7.80107 18.4294 7.82077 18.3784C7.84543 18.3059 7.80732 18.2228 7.74217 18.1576C7.74217 18.1576 7.74217 18.1576 7.74217 18.1576C7.73927 18.1547 7.73619 18.1518 7.73293 18.149C7.67645 18.1047 7.50732 18.0438 7.50732 18.2204V5.77957C7.50732 5.60297 7.67645 5.65389 7.73293 5.60957C7.73701 5.6064 7.74061 5.60375 7.74355 5.60156H16.2564C16.2594 5.60375 16.263 5.6064 16.2671 5.60957C16.3235 5.65389 16.4927 5.60297 16.4927 5.77957V9.28571C16.4927 9.69992 16.8285 10.0357 17.2427 10.0357C17.6569 10.0357 17.9927 9.69992 17.9927 9.28571V5.77957C17.9927 5.59803 17.974 5.42082 17.9387 5.25H20C20.5523 5.25 21 5.69771 21 6.25V17.75C21 18.3023 20.5523 18.75 20 18.75H15.5C15.0858 18.75 14.75 19.0858 14.75 19.5C14.75 19.9142 15.0858 20.25 15.5 20.25H20C21.2426 20.25 22.5 19.2426 22.5 17.75V6.25C22.5 5.00736 21.4926 4 20.25 4H3.75C2.50736 4 1.5 5.00736 1.5 6.25V17.75C1.5 18.9926 2.50736 20 3.75 20H4.92188C5.00632 20.6129 5.42386 21.1374 5.93805 21.4582C6.46729 21.7891 7.11206 21.9701 7.76445 21.9977C7.8649 22.0019 7.9622 21.9922 8.05515 21.9701C8.08114 21.9652 8.10652 21.9597 8.13121 21.9534C8.35086 21.8985 8.55984 21.8174 8.75215 21.713C9.09161 21.5286 9.42801 21.2519 9.69845 20.8703C9.97158 20.4847 10.1477 20.0179 10.1947 19.4748C10.2271 19.0976 10.1567 18.72 10.6635 18.5204C10.9239 18.4174 11.0991 18.1703 11.1064 17.8851C11.1131 17.6222 10.9573 17.3869 10.7199 17.2552C10.6362 17.2102 10.5512 17.1955 10.4858 17.1941C10.413 17.1926 10.3495 17.2085 10.3093 17.2229L10.3092 17.2229C10.2861 17.2315 10.2704 17.2387 10.29 17.2304C10.3769 17.1932 10.4934 17.146 10.6527 17.1213C10.864 17.0878 11.698|...
                  fill=""
                />
              </svg>

              <span
                class="menu-item-text"
                :class="sidebarToggle ? 'lg:hidden' : ''"
              >
                Orders
              </span>
            </a>
          </li>
          <!-- Menu Item Orders -->

          <!-- Menu Item Customers -->
          <li>
            <a
              href="{{ route('admin.customers.index') }}"
              class="menu-item group {{ $isCustomers ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isCustomers ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 12c2.4853 0 4.5-2.01472 4.5-4.5S14.4853 3 12 3 7.5 5.01472 7.5 7.5 9.51472 12 12 12zm0 1.5c-4.41828 0-8 2.4626-8 5.5V21h16v-2c0-3.0374-3.5817-5.5-8-5.5z"
                  fill=""
                />
              </svg>

              <span
                class="menu-item-text"
                :class="sidebarToggle ? 'lg:hidden' : ''"
              >
                Customers
              </span>
            </a>
          </li>
          <!-- Menu Item Customers -->

          <!-- Menu Item Reviews -->
          <li>
            <a
              href="{{ route('admin.reviews.index') }}"
              class="menu-item group {{ $isReviews ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isReviews ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                  fill=""
                />
              </svg>

              <span
                class="menu-item-text"
                :class="sidebarToggle ? 'lg:hidden' : ''"
              >
                Reviews
              </span>
            </a>
          </li>
          <!-- Menu Item Reviews -->

        </ul>
      </div>

      <!-- Others Group -->
      <div>
        <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
          <span
            class="menu-group-title"
            :class="sidebarToggle ? 'lg:hidden' : ''"
          >
            ACCOUNT
          </span>

          <svg
            :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
            class="mx-auto fill-current menu-group-icon"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
              fill=""
            />
          </svg>
        </h3>

        <ul class="flex flex-col gap-4 mb-6">
          <!-- Menu Item Profile -->
          <li>
            <a
              href="{{ route('admin.profile') }}"
              class="menu-item group {{ $isProfile ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isProfile ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M12 12c2.4853 0 4.5-2.01472 4.5-4.5S14.4853 3 12 3 7.5 5.01472 7.5 7.5 9.51472 12 12 12zm0 1.5c-4.41828 0-8 2.4626-8 5.5V21h16v-2c0-3.0374-3.5817-5.5-8-5.5z"
                  fill=""
                />
              </svg>

              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                Profile
              </span>
            </a>
          </li>
          <!-- Menu Item Profile -->

          <!-- Menu Item Settings -->
          <li>
            <a
              href="{{ route('admin.settings') }}"
              class="menu-item group {{ $isSettings ? 'menu-item-active' : 'menu-item-inactive' }}"
              :class="sidebarToggle ? 'lg:justify-center' : ''"
            >
              <svg
                class="menu-item-icon {{ $isSettings ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M10.2 3.8c.4-1.1 2-1.1 2.4 0l.56 1.53c.11.3.39.5.71.55.3.05.58-.06.8-.27l1.18-1.06c.85-.77 2.16.19 1.8 1.25l-.5 1.5c-.11.32-.06.67.13.94.19.27.5.43.84.43h1.62c1.13 0 1.65 1.51.72 2.1l-1.26.81c-.3.19-.44.54-.37.88.06.34.29.61.6.77l1.45.72c1 .5.4 1.9-.82 1.9h-1.61c-.34 0-.63.17-.83.43-.2.27-.25.63-.14.95l.5 1.5c.37 1.06-.93 2.03-1.8 1.25l-1.18-1.06c-.21-.2-.5-.32-.8-.27-.32.05-.6.25-.7.54l-.56 1.53c-.4 1.1-2 1.1-2.4 0l-.57-1.53c-.11-.3-.39-.5-.7-.54-.32-.05-.6.06-.8.27l-1.18 1.06c-.86.77-2.16-.2-1.8-1.25l.5-1.5c.09-.3.05-.66-.13-.93-.2-.27-.5-.43-.85-.43H4.55c-1.13 0-1.65-1.5-.72-2.1l1.26-.8c.3-.2.45-.54.37-.88-.06-.34-.29-.61-.6-.77l-1.45-.73c-1-.5-.4-1.9.82-1.9h1.61c.34 0 .63-.17.83-.43.2-.27.25-.63.14-.95l-.5-1.5c-.37-1.06.93-2.03 1.8-1.25l1.18 1.06c.21.2.5.32.8.27.32-.05.6-.25.7-.54l.56-1.53zM12 14.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"
                  fill=""
                />
              </svg>

              <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                Settings
              </span>
            </a>
          </li>
          <!-- Menu Item Settings -->

          <!-- Menu Item Logout -->
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button
                type="submit"
                class="menu-item group w-full menu-item-inactive"
                :class="sidebarToggle ? 'lg:justify-center' : ''"
              >
                <svg
                  class="menu-item-icon menu-item-icon-inactive"
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M8.5 4.5C8.08579 4.5 7.75 4.83579 7.75 5.25V18.75C7.75 19.1642 8.08579 19.5 8.5 19.5H19.5C19.9142 19.5 20.25 19.1642 20.25 18.75V5.25C20.25 4.83579 19.9142 4.5 19.5 4.5H8.5ZM5.25 5.25C5.25 3.59264 6.59264 2.25 8.25 2.25H19.75C20.2142 2.25 20.6589 2.4244 20.9853 2.71612C21.3038 3.0009 21.5 3.39677 21.5 3.83333V20.1667C21.5 21.1796 20.6796 22 19.6667 22H8.33333C7.32031 22 6.5 21.1797 6.5 20.1667V19.5H4.75C3.50736 19.5 2.5 18.4926 2.5 17.25V6.75C2.5 5.50736 3.50736 4.5 4.75 4.5H5.25ZM6.5 7.5V16.5H4.75C4.33579 16.5 4 16.1642 4 15.75V8.25C4 7.83579 4.33579 7.5 4.75 7.5H6.5ZM10.5 12C10.5 11.5858 10.8358 11.25 11.25 11.25H14.4393L13.7197 10.5303C13.4268 10.2374 13.4268 9.76256 13.7197 9.46967C14.0126 9.17678 14.4874 9.17678 14.7803 9.46967L16.7803 11.4697C17.0732 11.7626 17.0732 12.2374 16.7803 12.5303L14.7803 14.5303C14.4874 14.8232 14.0126 14.8232 13.7197 14.5303C13.4268 14.2374 13.4268 13.7626 13.7197 13.4697L14.4393 12.75H11.25C10.8358 12.75 10.5 12.4142 10.5 12Z"
                    fill=""
                  />
                </svg>

                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                  Logout
                </span>
              </button>
            </form>
          </li>
          <!-- Menu Item Logout -->
        </ul>
      </div>
    </nav>
    <!-- Sidebar Menu -->
  </div>
</aside>
