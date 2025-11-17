<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dash-container">
                    <div>
                        <button id="btn-add">+ Add New Post</button>
                    </div>
                    <div class="posts-header">
                        <h3>Your Posts</h3>
                    </div>
            <div class="voyage-cards">
                @foreach($posts as $post)
                    <div class="voyage-card">
                        <div class="voyage-image">
                            <img src="{{ asset('images/' . $post->image) }}" alt="Voyage 1" class="voyage-image" />
                        </div>
                        <div class="voyage-info">
                            <h3>Explore {{$post->title}}</h3>
                            <p>{{$post->content}}</p>
                        </div>
                        <div class="voyage-action">
                            <a href="{{route('generate-pdf', ['id' => $post->id])}}">Read Pdf</a>
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="add-voyage-container active">
                <div class="voyage-form-header">
                    <p>Add new Voyage</p>
                </div>
                <div class="voyage-form">
                    <form action="{{route('add-new-post')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div>
                            <input type="text" name="title" placeholder="Title" required/>
                            <input type="text" name="content" placeholder="Contexte" required/>
                        </div>
                        <div class="textarea-group">
                            <textarea name="description" placeholder="Description" required></textarea>
                        </div>
                        <div>
                            <textarea name="conseil" placeholder="Conseils" required></textarea>
                        </div>
                        <div>
                            <input type="file" name="image" required/>
                        </div>
                        <div class="form-button">
                            <button type="submit">Add Voyage</button>
                        </div>
                    </form>
                </div>
            </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
