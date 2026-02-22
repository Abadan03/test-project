<div class="container d-flex sticky-top flex-column justify-content-between text-center border-right p-3 w-100 px-0 vh-100">
  <div>
    <div class="logo_wrapper">
      <img src="/assets/image/logo.png" style="max-width: 90%">
    </div>
    <div>
      <ul class="nav flex-column nav-pills nav-fill py-4">
        <li class="nav-item">
          <a id="nav_link"
            class="nav-link text-start d-flex align-items-center {{ request()->is('dashboard*') ? 'active text-white' : 'text-dark' }}"
            href="{{ route('dashboard') }}">
            <i class="bi bi-house-door-fill mr-2"></i>
            <span class="mb-0">Dashboard Admin</span>
          </a>
          <a id="nav_link"
            class="nav-link text-start d-flex align-items-center {{ request()->is('student*') ? 'active text-white' : 'text-dark' }}"
            href="{{ route('student.index') }}">
            <span class="mb-0 ">Student</span>
          </a>
          <a id="nav_link"
            class="nav-link text-start d-flex align-items-center {{ request()->is('class*') ? 'active text-white' : 'text-dark' }}"
            href="{{ route('class.index') }}">
            <span class="mb-0 ">Classes</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
  <div>
    <div class="container-fluid text-start w-full p-0 mb-3">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button style="background-color: #F3797E;" onmouseleave="this.style.backgroundColor='#F3797E';"
          onmouseenter="this.style.backgroundColor='rgb(241, 79, 85)';" class="btn btn-sm btn-danger w-100"
          type="submit">
          <i class="bi bi-box-arrow-left" style="font-size:16px;"></i>
          <span>Logout</span>
        </button>
      </form>
    </div>
    <div class="container-fluid w-full border-top border-3">
      <p id="copyright" style="font-size: 12px;">&copy; 2026 EANNOVATE</p>
    </div>
  </div>
</div>