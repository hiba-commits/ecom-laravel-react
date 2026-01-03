<div>
    <!-- Simplicity is the consequence of refined emotions. - Jean D'Alembert -->
    <h1> Edit Product Form</h1>
    <form action="{{ route('product.update', $prod->id) }}" method="post">

        @csrf

        <input type="hidden" name="id" value="{{ $prod->id }}">

        <label>Name :</label>
        <input type="text" name="name" value="{{$prod->name}}"><br><br>

        <label>Description :</label>
        <textarea name="description" value="{{$prod->description}}">{{$prod->description}}</textarea><br><br>

        <label>Production date :</label>
        <input type="date" name="productionDate" value="{{$prod->productionDate}}"><br><br>


        <label>Type :</label>

        @if ($prod->type=='u')
        <input type="radio" name="type" value="u" checked> units
        <input type="radio" name="type" value="w"> weights <br><br>
        @else
        <input type="radio" name="type" value="u" checked> units
        <input type="radio" name="type" value="w" checked> weights <br><br>
        @endif

       <label>Category :</label>
       <select name="catid">
        
       <option value="">Choose here</option>
        @foreach ($cats as $cat)
        
        <option value="{{ $cat->id }}" 
            @if ($prod->catid == $cat->id) selected @endif>
            
        {{ $cat->name }} </option>
        @endforeach
        </select>



        <label>Picture :</label>
        <input value="{{$prod->picture}}" type="file" name="picture"><br><br>

        <button type="submit" >Submit</button>

   </form>
</div>
