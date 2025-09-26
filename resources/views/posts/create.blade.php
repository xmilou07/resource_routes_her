<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Post - Post Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-green-50 to-blue-50 min-h-screen">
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
                <i class="fas fa-pen-fancy text-green-600 mr-3"></i>
                Create New Post
            </h1>
            <p class="text-gray-600">Share your thoughts with the world</p>
        </div>

        <!-- Create Post Form -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-green-500 to-teal-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">
                    <i class="fas fa-edit mr-2"></i>
                    Write Your Post
                </h2>
            </div>

            <!-- Form Content -->
            <div class="p-8">
                <form action="{{ route('posts.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Title Field -->
                    <div class="space-y-2">
                        <label for="title" class="flex items-center text-lg font-semibold text-gray-700">
                            <i class="fas fa-heading text-green-600 mr-2"></i>
                            Post Title
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               required
                               placeholder="Enter an engaging title for your post..."
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors duration-200 text-lg"
                               value="{{ old('title') }}">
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
                            <i class="fas fa-align-left text-green-600 mr-2"></i>
                            Post Content
                        </label>
                        <textarea id="content" 
                                  name="content" 
                                  rows="12"
                                  required
                                  placeholder="Write your post content here... Share your ideas, experiences, or insights with your audience."
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors duration-200 resize-vertical">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="text-gray-500 text-sm">
                            <i class="fas fa-info-circle mr-1"></i>
                            Tip: Use clear paragraphs and engaging language to make your post more readable.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                        <button type="submit" 
                                class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-1">
                            <i class="fas fa-save mr-2"></i>
                            Publish Post
                        </button>
                        <a href="{{ route('posts.index') }}" 
                           class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition-colors duration-200 border border-gray-300">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Writing Tips Card -->
        <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                Writing Tips
            </h3>
            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-600">
                <div class="flex items-start space-x-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                    <span>Start with an attention-grabbing title</span>
                </div>
                <div class="flex items-start space-x-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                    <span>Use short paragraphs for better readability</span>
                </div>
                <div class="flex items-start space-x-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                    <span>Include personal experiences or examples</span>
                </div>
                <div class="flex items-start space-x-2">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                    <span>End with a clear conclusion or call to action</span>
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
