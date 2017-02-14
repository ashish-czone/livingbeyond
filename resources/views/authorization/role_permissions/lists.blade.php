<tr>
    <td>
        <ul>
            <?php foreach($groups as $group){ ?>
                <li><input type="checkbox" <?php //echo ()?> value="<?php echo $group->group_id ?>" class="check"> <span class="Collapsable"><?php echo @$group->title?> </span>

                    <ul>
                        <?php
                        if(isset($permissions[$group->group_id])){

                        foreach($permissions[$group->group_id] as $permission){ ?>

                            <li>
                                <input  <?php if (@$role_permisson_data){ echo(@$role_permisson_data->contains(@$permission->permission_id))?'checked':'';}?> name="permission_id[]" type="checkbox" value="<?php echo $permission->permission_id ?>"> <span><?php echo @$permission->permission?></span>
                            </li>

                        <?php }
                            }?>

                    </ul>

                </li>

            <?php }?>
        </ul>

    </td>
</tr>

