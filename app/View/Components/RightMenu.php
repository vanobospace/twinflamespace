<?php

namespace App\View\Components;

use App\Services\DataService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;

class RightMenu extends Component
{

    protected $popPosts;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(DataService $dataService)
    {
        $this->popPosts = $dataService->getPopPost();

    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.right-menu', ['popPosts' => $this->popPosts]);
    }

}
