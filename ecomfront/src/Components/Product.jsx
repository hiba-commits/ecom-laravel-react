import { useEffect, useState } from "react";
import { useParams, Link } from "react-router-dom";
import axios from "axios";

function Product() {
  const { id } = useParams();           // get :id from URL
  const [product, setProduct] = useState(null);

  useEffect(() => {
    axios
      .get(`http://localhost/ecom2/public/index.php/api/apiProducts/${id}`)
      .then((response) => {
        setProduct(response.data.product ?? response.data);
      });
  }, [id]);

  if (!product) {
    return <p>Loading product...</p>;
  }

  return (
    <div>
      <h2>Product Details</h2>

      <table border="1">
        <tbody>
          <tr>
            <th>Id</th>
            <td>{product.id}</td>
          </tr>
          <tr>
            <th>Name</th>
            <td>{product.name}</td>
          </tr>
          <tr>
            <th>Description</th>
            <td>{product.description}</td>
          </tr>
          <tr>
            <th>Price</th>
            <td>{product.price}</td>
          </tr>
          <tr>
            <th>Production Date</th>
            <td>{product.productionDate}</td>
          </tr>
          <tr>
            <th>Type</th>
            <td>{product.type}</td>
          </tr>
          <tr>
            <th>Picture</th>
            <td>
              <img
                src={`http://localhost/ecom2/public/pictures/${product.picture}`}
                alt={product.name}
                width="150"
              />
            </td>
          </tr>
        </tbody>
      </table>

      <br />

      <Link to="/products">⬅ Back to products</Link>
    </div>
  );
}

export default Product;
