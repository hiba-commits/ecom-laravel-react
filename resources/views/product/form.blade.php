<div>
    <!-- People find pleasure in different ways. I find it in keeping my mind clear. - Marcus Aurelius -->
    <h1>Product Form</h1>
    <form   enctype="multipart/form-data" action="{{route('product.add')}}" method="post">
        @csrf

        <label>Name :</label>
        <input type="text" name="name"><br><br>

        <label>Description :</label>
        <textarea name="description"></textarea><br><br>

        <label>Price :</label>
        <input type="number" name="price"><br><br>

        <label>Production date :</label>
        <input type="date" name="productionDate"><br><br>


        <label>Type :</label>
        <input type="radio" name="type" value="u"> units
        <input type="radio" name="type" value="w"> weights <br><br>


        <label>Picture :</label>
        <input type="file" name="picture"><br><br>

        <label>Category :</label>
        <select name="category">
            
            <option value="0">Choose here</option>
            @foreach ($cats as $cat)
            <option value={{$cat->id}}>{{$cat->name}}</option>
            @endforeach
           
        </select>

        <button type="submit" >Submit</button>

   </form>
</div>
