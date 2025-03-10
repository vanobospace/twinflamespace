<!-- SLIDE PANEL OVERLAY -->
<div id="eskimo-overlay"></div>
<!-- SLIDE PANEL -->
<div id="eskimo-panels">
    <aside id="eskimo-panel" class="eskimo-panel">
        <div class="eskimo-panel-inner">
            <!-- CLOSE SLIDE PANEL BUTTON -->
            <a href="#" class="eskimo-panel-close"><i class="fa fa-times"></i></a>
            <!-- AUTHOR BOX -->
            <div class="eskimo-author-box eskimo-widget">
                <div class="eskimo-author-img">
                    <img id="image_right" name="image_right"
                         src="{{asset('storage/photos/1/60f7374e49b5b.JPG')}}"
                        {{--onclick="imgPost()"--}}/>
                    <input id="thumbnail2" name="thumbnail2" hidden value="">
                    <input id="image_right2" name="image_right2" hidden value="">

                </div>
                <h5><span>О нас </span></h5>
                <p class="eskimo-author-subtitle">Близнецовое пламя</p>

                <p class="eskimo-author-description">
                    Отношения - инструмент данный нам <br>
                    Богом, для максимально эффективной и<br>
                    быстрой совместной духовной трансформации, <br>
                    личностного роста и пробуждения❤️
                </p>
                <div class="eskimo-author-box-btn">
                    {{--                                    <a class="btn btn-default" data-toggle="modal" data-target="#myModal" href="#">Написать нам</a>--}}
                    <a class="btn btn-default" href="{{ route('about.index') }}">Подробнее о Нас</a>

                </div>

            </div>
            <!-- The Modal -->
        {{--            <div class="modal fade" id="myModal">--}}
        {{--                <div class="modal-dialog modal-xl">--}}
        {{--                    <div class="modal-content">--}}

        {{--                        <!-- Modal Header -->--}}
        {{--                        <div class="modal-header">--}}
        {{--                            <h2>Напишите нам</h2>--}}
        {{--                            <button type="button" class="close" data-dismiss="modal">&times;</button>--}}
        {{--                        </div>--}}

        {{--                        <!-- Modal body -->--}}
        {{--                        <div class="modal-body">--}}
        {{--                            <form id="ajax-form" action="mailer.php" method="post">--}}
        {{--                                <div class="row">--}}
        {{--                                    <div class="col-12 col-lg-12">--}}
        {{--                                        <p>--}}
        {{--                                            <label>Имя</label><br/>--}}
        {{--                                            <input type="text" name="sendername" id="sendername" class="form-control"--}}
        {{--                                                   required="required" maxlength="50"/>--}}
        {{--                                        </p>--}}
        {{--                                        <p>--}}
        {{--                                            <label>Email</label><br/>--}}
        {{--                                            <input type="email" name="senderemail" id="senderemail" class="form-control"--}}
        {{--                                                   required="required" maxlength="50"/>--}}
        {{--                                        </p>--}}
        {{--                                        <p>--}}
        {{--                                            <label>Сообщение</label><br/>--}}
        {{--                                            <textarea name="sendermessage" id="sendermessage" required="required"--}}
        {{--                                                      class="form-control form-fixed-height"></textarea>--}}
        {{--                                        </p>--}}
        {{--                                        <button id="sendbutton" type="submit" class="btn btn-lg w-100">Отправить--}}
        {{--                                        </button>--}}
        {{--                                    </div>--}}
        {{--                                </div>--}}
        {{--                            </form>--}}
        {{--                            <div id="form-messages"></div>--}}
        {{--                        </div>--}}

        {{--                        <!-- Modal footer -->--}}
        {{--                        <div class="modal-footer">--}}
        {{--                            --}}{{--<button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>--}}
        {{--                        </div>--}}

        {{--                    </div>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        <!-- RECENT POSTS -->

                <x-right-menu/>

        </div>
    </aside>
</div>
<!-- FULLSCREEN SEARCH -->
<div id="eskimo-fullscreen-search">
    <div id="eskimo-fullscreen-search-content">
        <a href="#" id="eskimo-close-search"><i class="fa fa-times"></i></a>
        <form role="search" method="get" action="{{ route('search') }}" class="eskimo-lg-form">
            @csrf
            <div class="input-group">
                <input type="text" class="form-control form-control-lg" placeholder="Введите строку для поиска"
                       name="keywords"/>
                {{--<input type="hidden" name="search">--}}
                <div class="input-group-append">
                    <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>


