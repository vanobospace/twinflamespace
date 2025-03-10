<div>
    <div class="eskimo-recent-entries eskimo-widget">
        <h5 class="eskimo-title-with-border"><span>Популярные посты</span></h5>
        <ul>
            @foreach($popPosts as $post)
                <li>
                    <a href="{{ route('posts',['url'=>$post->url]) }}">{{ $post->title }}</a>&nbsp;
                    <span class="post-date"> {{$post->date_created}}</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
