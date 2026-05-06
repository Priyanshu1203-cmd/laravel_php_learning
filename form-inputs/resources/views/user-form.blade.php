<div>
<h2>Add New User</h2>

<!-- @if($errors->any())
@foreach($errors->all() as $error)
<div>
    {{$errors}}
</div>
@endforeach
@endif -->


<form action="adduser" method="post">
    @csrf
    <div class="input-wrapper">
        <input type="text" placeholder="enter user name" name="username" value="{{old('username')}}" 
        class="{{$errors->first('username')?'input-error':''}}">
        <span style='color:red' >@error('username'){{$message}}@enderror</span>
        </div>

        <div class="input-wrapper">
        <input type="text" placeholder="enter user email" name="email" 
        class="{{$errors->first('email')?'input-error':''}}">
        <span style='color:red' >@error('email'){{$message}}@enderror</span>
        </div>

        <div class="input-wrapper">
        <input type="text" placeholder="enter user city" name="city" 
        class="{{$errors->first('city')?'input-error':''}}">
        <span style='color:red' >@error('city'){{$message}}@enderror</span>
        </div>


    <div>
        <h4>User Skill</h4>
        <input type="checkbox" name="skill[]" value="PHP" id="php" >
        <label for="php" >PHP</label>
        <input type="checkbox" name="skill[]" value="NODE" id="node" >
        <label for="node" >NODE</label>
        <input type="checkbox" name="skill[]" value="JAVA" id="java" >
        <label for="java" >JAVA</label>
    </div>


    <!-- <div>
        <h4>Gender</h4>
        <input type="radio" name="gender" id="male" value="male">
        <label for="male" >male</label>
        <input type="radio" name="gender" id="female" value="female">
        <label for="female" >female</label>
    </div>

    <div>
        <h4>city</h4>
        <select name="city" id="city">
            <option value="Delhi">Delhi</option>
            <option value="gurgaon">gurgaon</option>
            <option value="UP">UP</option>
            <option value="UK">UK</option>
        </select>
    </div>
</br>
    <div>
        <input type="range" name="age" min="18" max="50" >
    </div> -->

    <button class="input-wrapper">
        Add New User
    </button>
    <span style='color:red' >@error('skill'){{$message}}@enderror</span>


</form>

</div>


<style>
    .input-wrapper input{
        border: orange 1px solid;
        height: 35px;
        width: 200px;
        border-radius: 2px;
        color: orange;
    }

    .input-wrapper{
        margin: 10px;
    }

    button{
        border: orange 1px solid;
        height: 35px;
        width: 200px;
        border-radius: 2px;
        color: orange;
        background-color: #fff;
        cursor: pointer;
    }

    .input-error{
        border:1px solid red;
        color:
    }

</style>