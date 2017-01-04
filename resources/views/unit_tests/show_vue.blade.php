@extends('layouts.demo')
@section('content')


    <div  id="app" class="container-fluid" style="padding: 20px">
        <fieldset> <legend>Section: app1</legend>
        <div class="row col-md-4">
            <h4 class="heading">Showing custom vue component</h4>
            <example></example>
        </div>
        <div class="row col-md-4">
            <h4 class="heading">Rendering variable</h4>
            <span v-text="tmp_variable"></span>
            <button v-on:click="myFunction">Reverse Text</button>
        </div>
        <div class="row col-md-4">
            <h4 class="heading">Coanditionals/ Loops</h4>
            <p v-if="bool_disp">Now you see me</p>

            <ol>
                <li v-for="todo in todos" v-text="todo.text"></li>
            </ol>
            <button v-on:click="addTodos">Add New Item</button> <button v-on:click="removeTodos">Remove Last Item</button>
        </div>
        </fieldset>
    </div>



<div  id="app-2" class="container-fluid" style="padding: 20px">
    <fieldset> <legend>Section: app2</legend>
        <div class="row col-md-4">
            <h4 class="heading">Binding Models</h4>
            <p v-text="data_1"></p>
            <input v-model="data_1">
        </div>

    </fieldset>
</div>




@stop