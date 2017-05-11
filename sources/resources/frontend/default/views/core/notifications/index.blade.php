@extends('theme.layouts.inner_layout')
@section('content')

<template id="nofifylist">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9 consult-tabel" id="b_section">
            <div class="holding-account">
                <div class="col-md-10">
                    <h4 class="text-center">Notifications</h4>
                </div>
            </div>

            <table class="table table-bordered table-responsive consult">
                <thead>
                <tr class="active">
                    <th>Date</th>
                    <th>Notification</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(notification, index) in notifications">
                    <td data-title="Date">@{{ siteDateFormat(notification.created_at) }}</td>

                    <td data-title="Notification">
                        <div v-if="notification.data.alias == 'subscription_activated'">
                        Your subscription has been activated on @{{siteDateFormat(notification.data.subscription_activation)}} and will expire on @{{siteDateFormat(notification.data.subscription_expire)}}.
                        </div>

                        <div v-else-if="notification.data.alias == 'subscription_activation_error'">
                            Your subscription couldn't be activated due to an error.<br>
                            <a href="<?php echo route('contact'); ?>">Please contact support</a>.
                        </div>

                        <div v-else-if="notification.data.alias == 'subscription_expiring'">
                            Your subscription is going to expire after @{{notification.data.duration}} days on @{{ notification.data.subscription_expiring_at }}. Please <a href="<?php echo route('subscriptions.createorrenew'); ?>">renew</a>.
                        </div>

                        <div v-else-if="notification.data.alias == 'subscription_expired'">
                            Your subscription expired on @{{ notification.data.subscription_expiring_at }}. Please <a href="<?php echo route('subscriptions.createorrenew'); ?>">renew</a>.
                        </div>


                        <div v-else-if="notification.data.alias == 'birthday_reminder'">
                            LivingBeyond wishes you happy birth day.
                        </div>

                        <div v-else-if="notification.data.alias == 'forgot_password_email'">
                           Your password reset mail sent successfully.
                        </div>

                        <div v-else-if="notification.data.alias == 'not_logged_in_0'">
                            You not have logged in for @{{notification.data.duration}} days.
                        </div>
                        <div v-else-if="notification.data.alias == 'not_logged_in_2'">
                            You not have logged in for @{{notification.data.duration}} days.
                        </div>
                        <div v-else-if="notification.data.alias == 'not_logged_in_4'">
                            You not have logged in for @{{notification.data.duration}} days.
                            The confidential information may shared to stop it,
                            Please login or contact admin
                        </div>
                        <div v-else-if="notification.data.alias == 'not_logged_in_10'">
                            @{{notification.data.user_name}},
                            You not have logged in for @{{notification.data.duration}} days,
                            We are sharing the confidential information.
                        </div>
                        <div v-else-if="notification.data.alias == 'confidant_mail'">
                            Epilogue shared with confidants.
                        </div>

                    </td>
                </tr>
                <tr v-if="!notifications.length">
                    <td colspan="2">
                        Records not found
                    </td>
                </tr>
                </tbody>
            </table>
            <div class="col-md-12">
                <pagination :data="laravelData" v-on:pagination-change-page="getResults"></pagination>
            </div>

        </div>


    </div>
</template>

<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">
                    <button type="button " class="close" aria-label="Close" v-on:click="closePopUp">
                        <span>&times;</span>
                    </button>
                    <div class="modal-header">
                        <section class="form-heading">
                            <slot name="header">

                            </slot>
                        </section>
                    </div>

                    <div class="modal-body">
                        <slot name="body">

                        </slot>
                    </div>

                </div>
            </div>
        </div>
    </transition>
</script>

<section id="login">
    <div class="container" id="user-details-grid">
        <notifications-list
            :notifications='<?php echo json_encode($notifications); ?>'
            fetch-url="<?php echo route('notifications.fetch'); ?>"
        >

        </notifications-list>

    </div>
    </div>
</section>

@stop
@section('script')
<script>

    new Vue({
        el: '#user-details-grid'
    })

</script>
@stop
<!-----DOCUMENT END------>