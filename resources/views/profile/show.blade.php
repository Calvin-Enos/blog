<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white bg-gray-800 shadow sm:rounded-lg">
                <div class="flex">
                    <div class="flex-1 pr-8">
                        <h1 class="text-5xl">{{ $user->name }}</h1>
                        <div class="mt-8">
                            @forelse ($posts as $post)
                                <x-post-item :post="$post"></x-post-item>
                            @empty
                                <div class="text-center text-gray-400 py-16">
                                    <p class="text-lg">No posts found.</p>
                                </div>
                            @endforelse

                            <div class="mt-8">
                                {{ $posts->links() }}
                            </div>
                        </div>
                    </div>
                    <div x-data="{
                        following: @js($isFollowing),
                        followersCount: @js($user->followers_count),
                        loading: false,
                        error: null,
                        follow() {
                            if (this.loading) return;
                            this.loading = true;
                            this.error = null;

                            axios.post(@js(route('follow', $user)))
                                .then(res => {
                                    this.following = res.data.following;
                                    this.followersCount = res.data.followersCount;
                                })
                                .catch(error => {
                                    const status = error.response?.status;
                                    if (status === 401 || status === 419) {
                                        window.location.href = @js(route('login'));
                                        return;
                                    }
                                    this.error = 'Something went wrong. Please try again.';
                                })
                                .finally(() => this.loading = false);
                        }
                    }" class="w-[320px] border-l px-8">
                        <x-user-avatar :user="$user" size="w-24 h-24" />
                        <h3>{{ $user->name }}</h3>
                        <p class="text-gray-500">
                            <span x-text="followersCount">{{ $user->followers_count }}</span> followers
                        </p>
                        <p>
                            {{ $user->bio }}
                        </p>
                        @if ($canFollow)
                            <div class="mt-4">
                                <button @click="follow()" type="button" :disabled="loading"
                                    class="rounded-full px-4 py-2 text-white font-medium shadow-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                    :class="following ? 'bg-red-600 hover:bg-red-700' : 'bg-emerald-600 hover:bg-emerald-700'"
                                    x-text="following ? 'Unfollow' : 'Follow'">
                                    {{ $isFollowing ? 'Unfollow' : 'Follow' }}
                                </button>
                                <p x-show="error" x-text="error" x-cloak class="mt-2 text-sm text-red-600"></p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>