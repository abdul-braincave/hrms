<div class="boards count-{{ @count($tasks) }}" id="tasks-view-wrapper">
    <!--each board-->
    @foreach ($boards as $board)
        <!--board-->
        @include('pages.saleorders.components.kanban.board')
    @endforeach
</div>
<!--ajax element-->
<span class="hidden" data-url=""></span>

<!--filter-->
@if (auth()->user()->is_team)
    @include('pages.saleorders.components.misc.filter-tasks')
@endif
<!--filter-->
