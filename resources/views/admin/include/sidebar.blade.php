<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu" data-widget="tree">
            <li class="{{ request()->is('home') ? 'active' : '' }}">
                <a href="{{ route('home') }}">
                    <i class="fa fa-home"></i>
                    <span>Home</span>
                </a>
            </li>

            <!-- <li class="treeview">
                <a href="javascript:void(0)">
                    <i class="fa fa-user"></i>
                    <span>Body Parts</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-down cutom-fonts-size"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="#"><i class="fa fa-circle-o"></i> Category</a></li>
                    <li><a href="#"><i class="fa fa-circle-o"></i> Simple Images</a>
                    </li>
                    <li><a href="#"><i class="fa fa-circle-o"></i> Tattoo Images</a>
                    </li>
                </ul>
            </li> -->

            <li class="{{ request()->is('replicate-store/christmas-decoration') ? 'active' : '' }}">
                <a href="{{ route('replicate-store', 'christmas-decoration') }}">
                    <i class="fa fa-tree"></i>
                    <span>Christmas Decoration</span>
                </a>
            </li>

            <li class="{{ request()->is('replicate-store/santa-hat') ? 'active' : '' }}">
                <a href="{{route('replicate-store','santa-hat')}}">
                    <i class="fa fa-hat-wizard"></i>
                    <span>Santa</span>
                </a>
            </li>
            <li class="{{ request()->is('replicate-store/cartoonify') ? 'active' : '' }}">
                <a href="{{route('replicate-store','cartoonify')}}">
                    <i class="fa fa-paint-brush"></i>
                    <span>Cartoonify</span>
                </a>
            </li>
        </ul>
    </section>
</aside>