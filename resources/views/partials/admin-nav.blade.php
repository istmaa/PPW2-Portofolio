<nav class="admin-bar surface-dark" aria-label="Admin workspace navigation">
    <div class="admin-bar-inner">
        <div class="admin-bar-links">
            <span class="admin-bar-tag">HQ Admin</span>
            <a href="{{ route('post.dashboard') }}" class="admin-bar-link {{ request()->routeIs('post.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('post.projects') }}" class="admin-bar-link {{ request()->routeIs('post.projects', 'projects.create', 'projects.edit') ? 'active' : '' }}">Projects</a>
            <a href="{{ route('post.contacts') }}" class="admin-bar-link {{ request()->routeIs('post.contacts*') ? 'active' : '' }}">Messages</a>
            <a href="{{ route('post.experiences.index') }}" class="admin-bar-link {{ request()->routeIs('post.experiences.*') ? 'active' : '' }}">Experience</a>
            <a href="{{ route('post.educations.index') }}" class="admin-bar-link {{ request()->routeIs('post.educations.*') ? 'active' : '' }}">Education</a>
            <a href="{{ route('projects.trash') }}" class="admin-bar-link {{ request()->routeIs('projects.trash') ? 'active' : '' }}">Trash</a>
            <a href="{{ route('profile.show') }}" class="admin-bar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">Settings</a>
        </div>
        <a href="{{ route('projects.create') }}" class="btn btn-lime btn-sm">+ New Project</a>
    </div>
</nav>
