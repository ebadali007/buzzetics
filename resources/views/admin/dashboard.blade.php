<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Buzzetic</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/styles.css?v=3.0">
    <style>
        :root {
            --sidebar-width: 280px;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar Styling --- */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: rgba(12, 14, 21, 0.95);
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 100;
            backdrop-filter: blur(20px);
            transition: var(--transition-smooth);
        }

        .sidebar-brand {
            padding: 30px 24px;
            font-family: var(--font-heading);
            font-size: 24px;
            font-weight: 800;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-user {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            background: var(--primary-glow);
            border: 1px solid var(--primary);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }

        .user-details h4 {
            font-size: 14px;
            font-weight: 600;
            margin: 0;
        }

        .user-details span {
            font-size: 11px;
            color: var(--text-muted);
        }

        .sidebar-nav {
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--text-muted);
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 500;
            transition: var(--transition-fast);
        }

        .sidebar-link:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.03);
        }

        .sidebar-link.active {
            color: white;
            background: var(--primary);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .sidebar-footer {
            padding: 24px;
            border-top: 1px solid var(--border-color);
        }

        .logout-btn {
            background: rgba(239, 68, 68, 0.06);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: var(--error);
            width: 100%;
            padding: 12px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition-fast);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: var(--error);
            color: white;
            border-color: var(--error);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        /* --- Main Content Styling --- */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            min-width: 0;
            padding: 40px;
            position: relative;
        }

        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .topbar-title {
            font-family: var(--font-heading);
            font-size: 28px;
            font-weight: 700;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.2fr 1.8fr;
            gap: 30px;
        }

        .admin-card {
            background: rgba(12, 14, 21, 0.75);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            padding: 30px;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            height: fit-content;
        }

        .card-title {
            font-family: var(--font-heading);
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 24px;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            color: var(--text-main);
            font-family: var(--font-body);
            font-size: 14px;
            transition: var(--transition-fast);
            outline: none;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 0 4px var(--primary-glow);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 12px 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
        }

        .alert {
            padding: 14px 20px;
            border-radius: var(--radius-md);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: var(--error);
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: var(--success);
        }

        .blog-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .blog-item {
            display: flex;
            gap: 20px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 16px;
            align-items: center;
            transition: var(--transition-fast);
        }

        .blog-item:hover {
            background: rgba(255, 255, 255, 0.04);
            border-color: var(--border-hover);
        }

        .blog-item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: var(--radius-md);
            flex-shrink: 0;
            background-color: var(--bg-tertiary);
        }

        .blog-item-info {
            flex-grow: 1;
            min-width: 0;
        }

        .blog-item-title {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .blog-item-meta {
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            gap: 12px;
        }

        .blog-item-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .blog-item-actions {
            flex-shrink: 0;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: var(--error);
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition-fast);
        }

        .btn-delete:hover {
            background: var(--error);
            color: white;
            border-color: var(--error);
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .empty-state i {
            font-size: 40px;
            margin-bottom: 12px;
            color: var(--primary);
        }

        /* --- Responsiveness Breakpoints --- */
        
        /* 1600px & 1440px (Large Desktops) */
        @media (max-width: 1600px) {
            .admin-main {
                padding: 40px;
            }
        }
        
        @media (max-width: 1440px) {
            .admin-main {
                padding: 30px;
            }
            .dashboard-grid {
                gap: 24px;
            }
        }

        /* 1366px & 1200px (Laptops) */
        @media (max-width: 1366px) {
            :root {
                --sidebar-width: 260px;
            }
            .topbar-title {
                font-size: 26px;
            }
        }
        
        @media (max-width: 1200px) {
            :root {
                --sidebar-width: 240px;
            }
            .admin-card {
                padding: 24px;
            }
            .dashboard-grid {
                grid-template-columns: 1.15fr 1.85fr;
            }
        }

        /* 1024px & 834px & 768px (Tablets / Small Laptops) */
        @media (max-width: 1024px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
            }

            .sidebar-nav {
                flex-direction: row;
                flex-wrap: wrap;
                padding: 12px 16px;
                gap: 8px;
            }

            .sidebar-link {
                padding: 8px 12px;
            }

            .sidebar-user {
                display: none;
            }

            .sidebar-footer {
                padding: 12px 16px;
                border-top: none;
            }

            .admin-main {
                margin-left: 0;
                padding: 30px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
        
        @media (max-width: 834px) {
            .admin-main {
                padding: 24px;
            }
            .topbar-title {
                font-size: 24px;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar-brand {
                padding: 20px 16px;
            }
            .sidebar-nav {
                padding: 8px 16px;
            }
        }

        /* 667px & 428px & 390px & 360px (Mobiles) */
        @media (max-width: 667px) {
            .admin-main {
                padding: 16px;
            }
            .admin-card {
                padding: 20px;
            }
            .blog-item {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .blog-item-img {
                width: 100%;
                height: 140px;
            }
            .btn-delete {
                width: 100%;
                height: 42px;
            }
        }
        
        @media (max-width: 428px) {
            .topbar-title {
                font-size: 20px;
            }
            .card-title {
                font-size: 16px;
            }
            .form-control {
                padding: 10px 14px;
                font-size: 13px;
            }
        }
        
        @media (max-width: 390px) {
            .sidebar-nav {
                justify-content: flex-start;
            }
            .sidebar-link {
                font-size: 13px;
                padding: 6px 10px;
            }
        }
        
        @media (max-width: 360px) {
            .admin-main {
                padding: 12px;
            }
            .admin-card {
                padding: 16px;
            }
            .topbar-title {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <a href="/" class="logo">
                    Buzzetic<span class="logo-dot"></span>
                </a>
            </div>
            
            <div class="sidebar-user">
                <div class="user-avatar">A</div>
                <div class="user-details">
                    <h4>Administrator</h4>
                    <span>admin@buzzetic.com</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link active">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
                <a href="{{ url('blog') }}" target="_blank" class="sidebar-link">
                    <i class="fa-solid fa-square-rss"></i> View Blog Page
                </a>
                <a href="/" target="_blank" class="sidebar-link">
                    <i class="fa-solid fa-globe"></i> View Website
                </a>
            </nav>

            <div class="sidebar-footer">
                <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-main">
            <header class="admin-topbar">
                <h1 class="topbar-title">Dashboard Overview</h1>
                <div style="font-size: 13px; color: var(--text-muted);">
                    <i class="fa-regular fa-calendar-days"></i> {{ date('F d, Y') }}
                </div>
            </header>

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Grid -->
            <div class="dashboard-grid">
                
                <!-- Left: Upload Form -->
                <div class="admin-card">
                    <h2 class="card-title"><i class="fa-solid fa-pen-nib" style="color: var(--primary);"></i> Upload New Blog</h2>
                    
                    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="title" class="form-label">Blog Title</label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="e.g., The Future of Digital Marketing in Dubai" value="{{ old('title') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="category" class="form-label">Category</label>
                            <select id="category" name="category" class="form-control" required>
                                <option value="SEO" {{ old('category') == 'SEO' ? 'selected' : '' }}>SEO</option>
                                <option value="Google Ads" {{ old('category') == 'Google Ads' ? 'selected' : '' }}>Google Ads</option>
                                <option value="Meta Ads" {{ old('category') == 'Meta Ads' ? 'selected' : '' }}>Meta Ads</option>
                                <option value="Lead Generation" {{ old('category') == 'Lead Generation' ? 'selected' : '' }}>Lead Generation</option>
                                <option value="Web Dev" {{ old('category') == 'Web Dev' ? 'selected' : '' }}>Web Dev</option>
                                <option value="Strategy" {{ old('category') == 'Strategy' ? 'selected' : '' }}>Strategy</option>
                                <option value="Marketing" {{ old('category') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="image" class="form-label">Blog Cover Image</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*" required style="padding: 9px 12px;">
                            <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Recommended size: 1200x800px. Max size: 5MB.</span>
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">Blog Description / Content</label>
                            <textarea id="description" name="description" class="form-control" placeholder="Write your blog post content here..." required>{{ old('description') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-submit">
                            Upload Blog <i class="fa-solid fa-cloud-arrow-up"></i>
                        </button>
                    </form>
                </div>

                <!-- Right: Blog List -->
                <div class="admin-card">
                    <h2 class="card-title"><i class="fa-solid fa-list-check" style="color: var(--primary);"></i> Uploaded Blogs ({{ $blogs->count() }})</h2>
                    
                    <div class="blog-list">
                        @forelse($blogs as $blog)
                            <div class="blog-item">
                                <img src="{{ asset('storage/' . $blog->image_path) }}" alt="{{ $blog->title }}" class="blog-item-img">
                                <div class="blog-item-info">
                                    <h3 class="blog-item-title">{{ $blog->title }}</h3>
                                    <div class="blog-item-meta">
                                        <span><i class="fa-solid fa-tags" style="color: var(--primary);"></i> {{ $blog->category }}</span>
                                        <span><i class="fa-regular fa-calendar"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                                <div class="blog-item-actions">
                                    <form action="{{ route('admin.blogs.delete', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog post?');" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" title="Delete Blog">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                <p>No blogs uploaded yet. Use the form on the left to add your first post!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
