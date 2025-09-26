<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - Post Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-blog text-2xl text-indigo-600 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Post Manager</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('posts.index') }}" 
                       class="text-gray-600 hover:text-indigo-600 font-medium transition-colors duration-200">
                        <i class="fas fa-list mr-2"></i>
                        All Posts
                    </a>
                    <a href="/" 
                       class="text-gray-600 hover:text-indigo-600 font-medium transition-colors duration-200">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-edit text-blue-600 mr-3"></i>
                Edit Post
            </h1>
            <p class="text-gray-600">Make changes to your existing post</p>
        </div>

        <!-- Edit Post Form -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">
                    <i class="fas fa-pen mr-2"></i>
                    Update Your Post
                </h2>
            </div>

            <!-- Form Content -->
            <div class="p-8">
                <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Title Field -->
                    <div class="space-y-2">
                        <label for="title" class="flex items-center text-lg font-semibold text-gray-700">
                            <i class="fas fa-heading text-blue-600 mr-2"></i>
                            Post Title
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               required
                               placeholder="Enter an engaging title for your post..."
                               value="{{ old('title', $post->title) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 text-lg">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Content Field -->
                    <div class="space-y-2">
                        <label for="content" class="flex items-center text-lg font-semibold text-gray-700">
                            <i class="fas fa-align-left text-blue-600 mr-2"></i>
                            Post Content
                        </label>
                        <textarea id="content" 
                                  name="content" 
                                  rows="12"
                                  required
                                  placeholder="Write your post content here..."
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 resize-vertical">{{ old('content', $post->content) }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Post Info -->
                    @if($post->created_at)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-700 mb-2">
                            <i class="fas fa-info-circle text-gray-500 mr-2"></i>
                            Post Information
                        </h4>
                        <div class="text-sm text-gray-600 space-y-1">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-plus mr-2 w-4"></i>
                                <span>Created: {{ $post->created_at->format('F j, Y \a\t g:i A') }}</span>
                            </div>
                            @if($post->updated_at && $post->updated_at != $post->created_at)
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-edit mr-2 w-4"></i>
                                    <span>Last updated: {{ $post->updated_at->format('F j, Y \a\t g:i A') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                        <button type="submit" 
                                class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-1">
                            <i class="fas fa-save mr-2"></i>
                            Update Post
                        </button>
                        <a href="{{ route('posts.index') }}" 
                           class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition-colors duration-200 border border-gray-300">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Posts
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-tools text-gray-600 mr-2"></i>
                Quick Actions
            </h3>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('posts.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors duration-200 text-sm">
                    <i class="fas fa-list mr-2"></i>
                    View All Posts
                </a>
                <a href="{{ route('posts.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-100 hover:bg-green-200 text-green-700 font-medium rounded-lg transition-colors duration-200 text-sm">
                    <i class="fas fa-plus mr-2"></i>
                    Create New Post
                </a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline-block"
                      onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 font-medium rounded-lg transition-colors duration-200 text-sm">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Post
                    </button>
                </form>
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