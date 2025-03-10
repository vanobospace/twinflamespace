<span wire:click="favoriteToggle" class="radio-inline float-right">
{{--    <button  style="background-color: transparent; border: none; " class="">--}}
    @if(!$favorite)
            <i class="fa fa-heart-o" style="color: #8d8d8d;" title="Добавить в избранное"></i>
        @else
            <i style="color: #1de80e; " class="fa fa-heart" title="Убрать из избранного"></i>
        @endif
{{--    </button>--}}
 </span>

