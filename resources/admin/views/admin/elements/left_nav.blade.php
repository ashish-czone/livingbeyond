<?php
use Czone\Menu\Models\Menu;

?>
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <!--  <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php /*echo asset('admin/images/user2-160x160.jpg');*/ ?>" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p>Admin</p>
                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>-->
        <!-- search form -->
        <!--   <form action="#" method="get" class="sidebar-form">
               <div class="input-group">
                   <input type="text" name="q" class="form-control" placeholder="Search...">
                   <span class="input-group-btn">
                   <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                   </button>
                 </span>
               </div>
           </form>-->
        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu">
            <li class="header">MAIN NAVIGATION</li>
            <?php
            $current_alias = \Route::currentRouteName();
            //$menu_items = Menu::getItems();
            $menu_items = [

                // user menu
                            array(
                               array(
                                     'title' => 'Manage Users',
                                     'route_alias' => 'admin.user.index',
                                     'route_url' => route('admin.user.index'),
                                     'icon' => 'fa-table',
                                     'children' => array(
                                     ),
                                 ),
                                 array(
                                     'title' => 'Manage Customers',
                                     'route_alias' => 'admin.user.index',
                                     'route_url' => route('admin.user.index', ['type' => 'customer']),
                                     'icon' => 'fa-table',
                                     'children' => array(
                                     ),
                                 ),
                                 array(
                                     'title' => 'Log Out',
                                     'route_alias' => 'admin.logout',
                                     'route_url' => route('admin.logout'),
                                     'icon' => 'fa-power-off',
                                     'children' => array(
                                     ),
                                 ),
                            ),

                        // ticket menu
                            array(
                                array(
                                    'title' => 'Manage Tickets',
                                    'route_alias' => 'admin.ticket',
                                    'route_url' => route('admin.ticket'),
                                    'icon' => 'fa-sticky-note-o',
                                    'children' => array(
                                    ),
                                ),
                            ),

                // subscription menu
                        array(

                            array(
                                'title' => 'Plan & Subscriptions',
                                'route_alias' => null,
                                'route_url' => null,
                                'icon' => 'fa-balance-scale',
                                'children' => array(
                                    array(
                                        'title' => 'User Subscriptions',
                                        'icon' => 'fa-users',
                                        'route_alias' => 'admin.subscription.index',
                                        'route_url' => route('admin.subscription.index')
                                    ),
                                    array(
                                        'title' => 'Subscription Types',
                                        'icon' => 'fa-sliders',
                                        'route_alias' => 'admin.subscriptionType.index',
                                        'route_url' => route('admin.subscriptionType.index')
                                    )

                                ),
                            ),

                        ),
                    //notificatin menu
                        array(
                              array(
                                  'title' => 'Manage Templates',
                                  'route_alias' => 'admin.templates',
                                  'route_url' => route('admin.templates'),
                                  'icon' => 'fa-table',
                                  'children' => array(
                                  ),
                              ),
                        ),
                // authorizaion menu roles
                        array(

                              array(
                                  'title' => 'Manage Roles',
                                  'icon' => '',
                                  'route_alias' => 'role.list',
                                  'route_url' => route('role.list'),
                                  'children' => array(
                                  )
                              ),

                        ),
                // documents menu
                            array(
                                  array(
                                      'title' => 'Documents',
                                      'route_alias' => 'documents',
                                      'route_url' => route('admin.documents.index'),
                                      'icon' => 'fa-book',
                                      'children' => array(
                                      ),
                                  ),
                            )
                        ];

            foreach ($menu_items as $root_items) {

                foreach ($root_items as $parent_items) {

                    $is_child_items = $parent_items['children'];
                   // $parent_alias_exist = Menu::checkAliasParentOrChild($parent_items['route_alias'], $current_alias);
                ?>
                <li class="<?php echo ($is_child_items)?'treeview':''?> <?php echo ($parent_items['route_alias'] == $current_alias)?'active':''?>">
                    <a href="<?php echo $parent_items['route_url'] ?>">
                        <i class="fa <?php echo ($parent_items['icon'])?$parent_items['icon']:'fa-table'; ?>"></i>
                        <span><?php echo $parent_items['title'] ?></span>

                       <?php if($is_child_items){?>

                        <span class="pull-right-container">
                          <i class="fa fa-angle-left pull-right"></i>
                        </span>
                        <?php }?>
                    </a>
                    <ul class="<?php echo ($is_child_items)?'treeview-menu':''?>">
                        <?php

                        foreach ($parent_items['children'] as $children_items) {

                        ?>
                            <li class="<?php echo ($children_items['route_alias'] == $current_alias)?'active':''?>"><a href="<?php echo $children_items['route_url'] ?>"><i
                                        class="fa <?php echo ($children_items['icon'])?$children_items['icon']:'fa-circle-o'; ?>"></i> <?php echo $children_items['title']?></a></li>
                        <?php } ?>
                    </ul>
                </li>
            <?php } }?>

        </ul>

    </section>
    <!-- /.sidebar -->
</aside>
