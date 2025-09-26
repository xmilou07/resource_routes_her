<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-blog text-2xl text-indigo-600 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Post Manager</h1>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                Welcome to Post Manager
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                Create, manage, and organize your blog posts with ease
            </p>
        </div>

        <!-- Action Cards -->
        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <!-- View Posts Card -->
            <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="p-8">
                    <div class="flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-6 mx-auto">
                        <i class="fas fa-list-alt text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-800 text-center mb-4">View Posts</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Browse through all your existing blog posts, edit, or delete them as needed.
                    </p>
                    <div class="text-center">
                        <a href="{{ route('posts.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                            <i class="fas fa-eye mr-2"></i>
                            View All Posts
                        </a>
                    </div>
                </div>
            </div>

            <!-- Create Post Card -->
            <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="p-8">
                    <div class="flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-6 mx-auto">
                        <i class="fas fa-plus-circle text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-800 text-center mb-4">Create Post</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Write a new blog post and share your thoughts with the world.
                    </p>
                    <div class="text-center">
                        <a href="{{ route('posts.create') }}" 
                           class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                            <i class="fas fa-pen mr-2"></i>
                            Create New Post
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-8">Features</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 bg-purple-100 rounded-full mb-4 mx-auto">
                        <i class="fas fa-edit text-purple-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">Easy Editing</h4>
                    <p class="text-gray-600 text-sm">Simple and intuitive post editing interface</p>
                </div>
                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 bg-orange-100 rounded-full mb-4 mx-auto">
                        <i class="fas fa-trash-alt text-orange-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">Quick Actions</h4>
                    <p class="text-gray-600 text-sm">Delete unwanted posts with one click</p>
                </div>
                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 bg-teal-100 rounded-full mb-4 mx-auto">
                        <i class="fas fa-mobile-alt text-teal-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">Responsive</h4>
                    <p class="text-gray-600 text-sm">Works perfectly on all devices</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-4xl mx-auto px-4 py-8 text-center">
            <p>&copy; 2025 Post Manager. Built with Laravel & Tailwind CSS.</p>
        </div>
    </footer>
</body>

</html>