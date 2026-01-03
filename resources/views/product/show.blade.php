<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->

    <h1 style="color:rgb(80, 30, 130) ">Product sheet </h1>
    <fieldset style="background-color: rgb(172, 210, 209)">
    <label for="n">Name :</label>
    {{$prod->name}}<br>
     </fieldset><br>

    <fieldset style="background-color: rgb(172, 210, 209)">
    <label for="d">Description :</label>
    {{$prod->description}}<br>
     </fieldset><br>

    <fieldset style="background-color: rgb(172, 210, 209)">
    <label for="pr">Production Date :</label>
    {{$prod->productionDate}}<br>
     </fieldset><br>
    
    <fieldset style="background-color: rgb(172, 210, 209)">
    <label for="t">Type :</label>
    {{$prod->type}}<br>
     </fieldset><br>

    <fieldset style="background-color: rgb(172, 210, 209)">
    <label >Category :</label>
    {{$prod->catid}}<br>
    </fieldset><br>

    <fieldset style="background-color: rgb(172, 210, 209)">
    <label for="pi">Picture :</label>
    {{$prod->picture}}<br>
    </fieldset><br>

    <a href="{{route('products')}}">Back </a>
</div>
