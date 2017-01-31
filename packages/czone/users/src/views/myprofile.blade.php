@extends('frontend::layouts.default')
@section('content')

    <h1><small>My Profile</small></h1>

    <div>
        <?php if($user->thumbnails){ ?>
            <div>
                <?php
                    $thumbnails = json_decode($user->thumbnails);
                ?>
                <img src="<?php echo asset('storage/'.$thumbnails->SMALL_IMAGE); ?>" />
            </div>
            <?php } ?>
        <table>
            <tr>
                <td>Name</td>
                <td>:</td>
                <td><?php echo $user->name; ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td><?php echo $user->email; ?></td>
            </tr>
            <tr>
                <td>Mobile</td>
                <td>:</td>
                <td><?php echo $user->mobile; ?></td>
            </tr>
            <tr>
                <td>Date Of Birth</td>
                <td>:</td>
                <td><?php echo $user->date_of_birth; ?></td>
            </tr>
            <tr>
                <td><a href="<?php echo route('myProfile.edit') ?>">Update Profile</a></td>
                <td></td>
                <td></td>
            </tr>
        </table>
    </div>

@stop