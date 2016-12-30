<?php $cnt = 1;
foreach ($tickets as $data) { ?>

    <tr>
        <th>{{$cnt++}}</th>
        <td><?php echo $data->name?></td>
        <td><?php echo $data->email?></td>
        <td><?php echo $data->message?></td>
        <td align="center">

         <a href="#" data-href="<?php echo route('admin.ticket.delete',[$data->ticket_id])?>" data-toggle="modal" data-target="#confirm-delete"><i class="fa fa-fw fa-trash-o"></i></a>
        </td>
    </tr>
<?php } ?>

<div class="modal fade js-confirm-delete" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                Delete Ticket
            </div>
            <div class="modal-body">
               Are you sure want to delete this ticket.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger btn-ok">Delete</a>
            </div>
        </div>
    </div>
</div>