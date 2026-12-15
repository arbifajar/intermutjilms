<ul class="list-unstyled">
    <li class="dropdown pc-h-item header-user-profile">
        @php
            $avatarPath = public_path('storage/avatars/' . Auth::user()->avatar);
            $avatarUrl = asset('storage/avatars/' . Auth::user()->avatar);
            
            if (!Auth::user()->avatar || !file_exists($avatarPath)) {
                $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=0D6EFD&color=fff';
            }
        @endphp
        <a
            class="pc-head-link dropdown-toggle arrow-none me-0"
            data-bs-toggle="dropdown"
            href="#"
            role="button"
            aria-haspopup="false"
            data-bs-auto-close="outside"
            aria-expanded="false"
        >
            <img src="{{ $avatarUrl }}" alt="user-image" class="user-avtar">
            <span>{{Auth::user()->name}}</span>
        </a>
        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
            <div class="dropdown-header">
                <div class="d-flex mb-1">
                    <div class="flex-shrink-0">
                    <img src="{{ $avatarUrl }}" alt="user-image" class="user-avtar wid-35">
                    </div>
                    <div class="flex-grow-1 ms-3">
                    <h6 class="mb-1">{{Auth::user()->name}}</h6>
                    <span>{{Auth::user()->username}}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="pc-head-link bg-transparent border-0"><i class="ti ti-power text-danger"></i></button></form>
                </div>
            </div>
            <div class="tab-content" id="mysrpTabContent">
                <div class="tab-pane fade show active" id="drp-tab-1" role="tabpanel" aria-labelledby="drp-t1" tabindex="0">
                    <a href="{{url('/profile')}}" class="dropdown-item">
                    <i class="ti ti-edit-circle"></i>
                    <span>Edit Profile</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item border-0">
                    <i class="ti ti-power"></i>
                    <span>Logout</span>
                    </button></form>
                </div>
            </div>
        </div>
    </li>
</ul>