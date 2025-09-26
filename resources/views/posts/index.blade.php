<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts - Post Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-blog text-2xl text-indigo-600 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Post Manager</h1>
                </div>
                <a href="{{ route('posts.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                    <i class="fas fa-plus mr-2"></i>
                    New Post
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">
                        <i class="fas fa-list-alt text-indigo-600 mr-3"></i>
                        All Posts
                    </h1>
                    <p class="text-gray-600">Manage and organize your blog posts</p>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <a href="/" 
                       class="inline-flex items-center px-4 py-2 text-gray-600 hover:text-indigo-600 font-medium transition-colors duration-200">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </div>
            </div>
        </div>

        <!-- Posts Container -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            @if(isset($posts) && count($posts) > 0)
                <!-- Posts Header -->
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">
                        <i class="fas fa-newspaper mr-2"></i>
                        Your Posts ({{ count($posts) }})
                    </h2>
                </div>

                <!-- Posts List -->
                <div class="divide-y divide-gray-200">
                    @foreach($posts as $index => $post)
                        <div class="p-6 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-start space-x-4">
                                        <div class="flex-shrink-0">
                                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                                {{ $index + 1 }}
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-xl font-semibold text-gray-800 mb-2 truncate">
                                                {{ $post->title }}
                                            </h3>
                                            @if(isset($post->content))
                                                <p class="text-gray-600 line-clamp-2">
                                                    {{ Str::limit($post->content, 120) }}
                                                </p>
                                            @endif
                                            <div class="flex items-center mt-3 text-sm text-gray-500">
                                                <i class="fas fa-calendar mr-1"></i>
                                                <span>{{ $post->created_at ? $post->created_at->format('M d, Y') : 'No date' }}</span>
                                                @if($post->updated_at && $post->updated_at != $post->created_at)
                                                    <span class="mx-2">•</span>
                                                    <i class="fas fa-edit mr-1"></i>
                                                    <span>Updated {{ $post->updated_at->format('M d, Y') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex items-center space-x-2 ml-4">
                                    <a href="{{ route('posts.edit', $post->id) }}" 
                                       class="inline-flex items-center px-3 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 font-medium rounded-lg transition-colors duration-200 text-sm">
                                        <i class="fas fa-edit mr-1"></i>
                                        Edit
                                    </a>
                                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Are you sure you want to delete this post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-2 bg-red-100 hover:bg-red-200 text-red-700 font-medium rounded-lg transition-colors duration-200 text-sm">
                                            <i class="fas fa-trash mr-1"></i>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6 mx-auto">
                        <i class="fas fa-file-alt text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">No Posts Found</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">
                        You haven't created any posts yet. Start by creating your first blog post!
                    </p>
                    <a href="{{ route('posts.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-plus mr-2"></i>
                        Create Your First Post
                    </a>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="/" 
               class="inline-flex items-center px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 font-medium rounded-lg border border-gray-300 transition-colors duration-200 shadow-sm hover:shadow-md">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Home
            </a>
            <a href="{{ route('posts.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                <i class="fas fa-plus mr-2"></i>
                Create New Post
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-6xl mx-auto px-4 py-8 text-center">
            <p>&copy; 2025 Post Manager. Built with Laravel & Tailwind CSS.</p>
        </div>
    </footer>
</body>

</html>