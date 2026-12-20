<nav class="admin-subnav" aria-label="Navigasi panel admin">
    <div class="admin-subnav-inner">
        <div class="admin-subnav-links">
            <span class="admin-subnav-label">Panel Admin</span>
            <a href="{{ route('post.dashboard') }}" class="admin-subnav-link {{ request()->routeIs('post.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('post.projects') }}" class="admin-subnav-link {{ request()->routeIs('post.projects', 'projects.create', 'projects.edit') ? 'active' : '' }}">Kelola Proyek</a>
            <a href="{{ route('post.contacts') }}" class="admin-subnav-link {{ request()->routeIs('post.contacts*') ? 'active' : '' }}">Pesan Masuk</a>
            <a href="{{ route('post.experiences.index') }}" class="admin-subnav-link {{ request()->routeIs('post.experiences.*') ? 'active' : '' }}">Pengalaman</a>
            <a href="{{ route('post.educations.index') }}" class="admin-subnav-link {{ request()->routeIs('post.educations.*') ? 'active' : '' }}">Pendidikan</a>
            <a href="{{ route('projects.trash') }}" class="admin-subnav-link {{ request()->routeIs('projects.trash') ? 'active' : '' }}">Trash</a>
        </div>
        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">Tambah Project</a>
    </div>
</nav>
