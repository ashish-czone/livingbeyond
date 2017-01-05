@extends('layouts.demo')
@section('content')

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<link href="https://fonts.googleapis.com/css?family=Lato:100" rel="stylesheet" type="text/css">
<style>
    .control {
        position: relative;
        text-align: left;
    }
    .input.is-danger, .textarea.is-danger {
        border-color: #ff3860;
    }
    .help {
        display: block;
        font-size: 11px;
        margin-top: 5px;
    }
    .help.is-danger {
        color: #ff3860;
    }

</style>
<div id="app-form" class="container-fluid" style="padding: 20px">
   <fieldset> <legend>Section: Form validation and submit</legend>
        <div class="row col-md-4">
            <h4 class="heading">Form Validation</h4>
            <form @submit.prevent="createPost" method="POST">
                <legend>Create Post</legend>

                <div class="form-group">
                    <label>Post Title</label>
                    <p class="control has-icon has-icon-right">
                        <input type="text" name="title" class="form-control" v-model="post.title" v-validate.initial="post.title" data-vv-rules="required" :class="{'input': true, 'is-danger': vErrors.has('title') }" value="">

                        <i v-show="vErrors.has('title')" class="fa fa-warning"></i>
                        <span v-show="vErrors.has('title')" class="help is-danger" v-text="vErrors.first('title')"></span>
                    </p>

                </div>

                <div class="form-group">
                    <label>Post Body</label>
                    <p class="control has-icon has-icon-right">

                        <textarea name="body" class="form-control" v-validate.initial="post.body" data-vv-rules="required" :class="{'input': true, 'is-danger': vErrors.has('body') }" rows="5" v-model="post.body"></textarea>

                        <i v-show="vErrors.has('body')" class="fa fa-warning"></i>
                        <span v-show="vErrors.has('body')" class="help is-danger" v-text="vErrors.first('body')"></span>
                    </p>
                </div>

            <!--    <div class="column is-12">
                    <label class="label" for="email">Email</label>
                    <p :class="{ 'control': true }">
                        <input v-validate v-validate.initial="post.email" data-vv-rules="required|email" :class="{'input': true, 'is-danger': vErrors.has('email') }" name="email" type="text" placeholder="Email">
                        <span v-show="vErrors.has('email')" class="help is-danger" v-text="vErrors.first('email')"></span>
                    </p>
                </div>
-->

                <div class="form-group">
                    <label class="label">Email</label>
                    <p class="control has-icon has-icon-right">
                        <input name="email" v-model="post.email" v-validate.initial="post.email" data-vv-rules="required|email" :class="{'input': true, 'is-danger': vErrors.has('email') }" type="text" placeholder="Email" class="form-control">
                        <i v-show="vErrors.has('email')" class="fa fa-warning"></i>
                        <span v-show="vErrors.has('email')" class="help is-danger" v-text="vErrors.first('email')"></span>
                    </p>
                </div>

                <button type="submit" class="btn btn-primary">Create Post</button>
            </form>
        </div>

    </fieldset>


    <!--<form  @submit.prevent="validateBeforeSubmit">
        <div class="column is-12">
            <label class="label">Email</label>
            <p class="control has-icon has-icon-right">
                <input name="email" v-model="email" v-validate.initial="email" data-vv-rules="required|email" :class="{'input': true, 'is-danger': vErrors.has('email') }" type="text" placeholder="Email">
                <i v-show="vErrors.has('email')" class="fa fa-warning"></i>
                <span v-show="vErrors.has('email')" class="help is-danger" v-text="vErrors.first('email')"></span>
            </p>
        </div>
        <div class="column is-12">
            <label class="label">Name</label>
            <p class="control has-icon has-icon-right">
                <input name="name" v-model="name" v-validate.initial="name" data-vv-rules="required|alpha" :class="{'input': true, 'is-danger': vErrors.has('name') }" type="text" placeholder="Name">
                <i v-show="vErrors.has('name')" class="fa fa-warning"></i>
                <span v-show="vErrors.has('name')" class="help is-danger" v-text="vErrors.first('name')"></span>
            </p>
        </div>
        <div class="column is-12">
            <label class="label">Phone</label>
            <p class="control has-icon has-icon-right">
                <input name="phone" v-model="phone" v-validate.initial="phone" data-vv-rules="required|numeric" :class="{'input': true, 'is-danger': vErrors.has('phone') }" type="text" placeholder="Phone">
                <i v-show="vErrors.has('phone')" class="fa fa-warning"></i>
                <span v-show="vErrors.has('phone')" class="help is-danger" v-text="vErrors.first('phone')"></span>
            </p>
        </div>
        <div class="column is-12">
            <label class="label">Website</label>
            <p class="control has-icon has-icon-right">
                <input name="url" v-model="url" v-validate.initial="url" data-vv-rules="required|url" :class="{'input': true, 'is-danger': vErrors.has('url') }" type="text" placeholder="Website">
                <i v-show="vErrors.has('url')" class="fa fa-warning"></i>
                <span v-show="vErrors.has('url')" class="help is-danger" v-text="vErrors.first('url')"></span>
            </p>
        </div>

        <p class="control">
            <button class="button is-primary" type="submit">Submit</button>
        </p>
    </form>-->

</div>


@stop