<!-- Корневой комментарий -->
<div class="mt-4 p-5 bg-slate-800/50 rounded-lg border-l-2 border-slate-700">
    <div class="flex items-start gap-3 mb-2">
        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-green-500 to-teal-500 flex items-center justify-center font-bold text-sm flex-shrink-0">
            {{ substr($comment->user->name, 0, 1) }}
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap text-sm">
                <span class="font-semibold text-white">{{ $comment->user->name }}</span>
                <span class="text-slate-500">•</span>
                <span class="text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-slate-300 mt-1">{{ $comment->content }}</p>

            <!-- Ответить на корневой комментарий -->
            <button onclick="toggleReplyForm('reply-{{ $comment->id }}')" class="text-blue-400 text-sm mt-2">Ответить</button>
        </div>
    </div>

    <!-- Форма ответа на корневой комментарий -->
    <form id="reply-{{ $comment->id }}" action="{{ route('comments.store', $post->id) }}" method="POST" class="mt-2 hidden">
        @csrf
        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
        <textarea name="content" rows="2" class="w-full p-2 rounded-lg bg-slate-700/50 text-white text-sm resize-none" placeholder="Ответить {{ $comment->user->name }}..." required></textarea>
        <div class="flex gap-2 mt-1">
            <button type="submit" class="px-3 py-1 bg-blue-600 rounded-lg text-white text-sm hover:bg-blue-500">Отправить</button>
            <button type="button" onclick="toggleReplyForm('reply-{{ $comment->id }}')" class="px-3 py-1 bg-slate-700 rounded-lg text-white text-sm hover:bg-slate-600">Отмена</button>
        </div>
    </form>

    <!-- Все ответы на одном уровне -->
    @php
        $allReplies = $comment->allRepliesFlattened();
    @endphp

    @if($allReplies->count() > 0)
        <button onclick="toggleReplies('replies-{{ $comment->id }}')" class="text-slate-400 text-sm mt-2 hover:text-blue-400 transition font-medium">
            Показать ответы ({{ $allReplies->count() }})
        </button>

        <div id="replies-{{ $comment->id }}" class="mt-2 space-y-2 hidden">
            @foreach($allReplies as $reply)
                <div class="p-4 bg-slate-700/50 rounded-lg border-l-2 border-blue-500">
                    <div class="flex items-start gap-2 text-sm">
                        <span class="font-semibold text-white">{{ $reply->user->name }}</span>
{{--                        @if($reply->parent && $reply->parent->user)--}}
                            <span class="text-slate-400">→ {{ $reply->parent->user->name }}</span>
{{--                        @endif--}}
                        <span class="text-slate-400 text-xs">• {{ $reply->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-slate-300 mt-1">{{ $reply->content }}</p>

                    <!-- Ответить на ответ -->
                    <button onclick="toggleReplyForm('reply-{{ $reply->id }}')" class="text-blue-400 text-sm mt-1">Ответить</button>

                    <!-- Форма ответа на ответ -->
                    <form id="reply-{{ $reply->id }}" action="{{ route('comments.store', $post->id) }}" method="POST" class="mt-1 hidden">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $reply->id }}">
                        <textarea name="content" rows="2" class="w-full p-2 rounded-lg bg-slate-700/50 text-white text-sm resize-none" placeholder="Ответить {{ $reply->user->name }}..." required></textarea>
                        <div class="flex gap-2 mt-1">
                            <button type="submit" class="px-3 py-1 bg-blue-600 rounded-lg text-white text-sm hover:bg-blue-500">Отправить</button>
                            <button type="button" onclick="toggleReplyForm('reply-{{ $reply->id }}')" class="px-3 py-1 bg-slate-700 rounded-lg text-white text-sm hover:bg-slate-600">Отмена</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>

@if($level === 0)
    <script>
        function toggleReplyForm(id) {
            document.getElementById(id).classList.toggle('hidden');
        }
        function toggleReplies(id) {
            document.getElementById(id).classList.toggle('hidden');
        }
    </script>
@endif
