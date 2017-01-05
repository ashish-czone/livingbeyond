@extends('layouts.demo')
@section('content')


<div id="app-form" class="container-fluid" style="padding: 20px">
    <fieldset> <legend>Section: Form validation and submit</legend>
        <div class="row col-md-4">
            <h4 class="heading">Form Validation</h4>
           <form>
               <table>
                   <tr>
                       <td>Name : </td>
                       <td><input type="text" name="name"></td>
                   </tr>
                   <tr>
                       <td>Email : </td>
                       <td><input type="text" name="email"></td>
                   </tr>
                   <tr>
                       <td>Mobile : </td>
                       <td><input type="text" name="mobile"></td>
                   </tr>
                   <tr>
                       <td>Sex : </td>
                       <td><input type="radio" name="sex" value="M">Male
                           <input type="radio" name="sex" value="M">Female
                       </td>
                   </tr>
                   <tr>
                       <td>State : </td>
                       <td><select name="state" style="width: 180px;">
                               <option value="">======== State =========== </option>
                               <option value="Delhi">Delhi</option>
                               <option value="UP">UP</option>
                           </select></td>
                   </tr>
                   <tr>
                       <td>Message : </td>
                       <td><textarea name="message"></textarea></td>
                   </tr>
                   <tr>

                   </tr>
                   <tr>
                       <td>&nbsp;</td>
                       <td><input type="submit"></td>

                   </tr>
               </table>

           </form>
        </div>

    </fieldset>


</div>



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




<div id="app-3" class="container-fluid" style="padding: 20px">
    <fieldset> <legend>Section: app3</legend>
        <div class="row col-md-4">
            <h4 class="heading">Binding Models</h4>
            <p v-text="data_2"></p>
            <input v-model="data_2">
        </div>

    </fieldset>


</div>




<div id="app-4" class="container-fluid" style="padding: 20px">
    <fieldset> <legend>Section: app4</legend>
        <div class="row col-md-4">
            <h4 class="heading">Form input binding</h4>
            <input v-model="message" placeholder="edit me">
            <p>Message is: <span v-text="message"></p>
        </div>

    </fieldset>


</div>


@stop