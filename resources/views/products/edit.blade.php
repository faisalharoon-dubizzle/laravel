<form action="/products/1" method="POST">
    @csrf
    <!-- Method Spoofing: HTML POST ko PUT method mein convert kar dega -->
    @method('PUT') 

    <input type="text" name="name" value="Laptop">
    <button type="submit">Update Product</button>
</form>