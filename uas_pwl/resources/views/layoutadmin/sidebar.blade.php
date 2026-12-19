<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="/" class="brand-link">
    <img src="{{ asset('adminlte/dist/img/AdminLTELogo.png') }}" alt="Logo"
         class="brand-image img-circle elevation-3" style="opacity:.8">
    <span class="brand-text font-weight-light">PERPUSTAKAAN</span>
  </a>

  <div class="sidebar">
    <nav class="mt-3">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
        <li class="nav-item">
          <a href="/buku" class="nav-link {{ ($slug == 'buku') ? 'active' : '' }}">
            <i class="nav-icon fas fa-book"></i>
            <p>Buku</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
