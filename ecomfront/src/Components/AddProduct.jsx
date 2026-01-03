import { useState } from "react";
import axios from "axios";
import { useNavigate, Link } from "react-router-dom";

function AddProduct() {
  const navigate = useNavigate();

  const [formData, setFormData] = useState({
    name: "",
    description: "",
    price: "",
    productionDate: "",
    type: "",
    catid: "",
    file: null
  });

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData({ ...formData, [name]: value });
  };

  const handleFileChange = (e) => {
    setFormData({ ...formData, file: e.target.files[0] });
  };

  const handleSubmit = (e) => {
    e.preventDefault();

    const data = new FormData();
    data.append("name", formData.name);
    data.append("description", formData.description);
    data.append("price", formData.price);
    data.append("productionDate", formData.productionDate);
    data.append("type", formData.type);
    data.append("catid", formData.catid);
    data.append("file", formData.file);

    axios
      .post("http://localhost/ecom2/public/index.php/api/apiProducts", data)
      .then(() => navigate("/products"))
      .catch((error) =>
        console.error("ADD PRODUCT ERROR:", error.response?.data || error)
      );
  };

  return (
    <div style={{ maxWidth: "500px", margin: "20px auto" }}>
      <h2>Add Product</h2>

      <form onSubmit={handleSubmit} encType="multipart/form-data">
        
        <div>
          <label>Name</label><br />
          <input
            type="text"
            name="name"
            value={formData.name}
            onChange={handleChange}
            required
          />
        </div>

        <div>
          <label>Description</label><br />
          <input
            type="text"
            name="description"
            value={formData.description}
            onChange={handleChange}
            required
          />
        </div>

        <div>
          <label>Price</label><br />
          <input
            type="number"
            name="price"
            value={formData.price}
            onChange={handleChange}
            required
          />
        </div>

        <div>
          <label>Production Date</label><br />
          <input
            type="date"
            name="productionDate"
            value={formData.productionDate}
            onChange={handleChange}
            required
          />
        </div>

        <div>
          <label>Type</label><br />
          <input
            type="text"
            name="type"
            maxLength="2"
            value={formData.type}
            onChange={handleChange}
            required
          />
        </div>

        <div>
          <label>Category</label><br />
          <select
            name="catid"
            value={formData.catid}
            onChange={handleChange}
            required
          >
            <option value="">-- Select Category --</option>
            <option value="1">Electronics</option>
            <option value="2">Clothes</option>
            <option value="3">Food</option>
          </select>
        </div>

        <div>
          <label>Picture</label><br />
          <input
            type="file"
            name="file"
            onChange={handleFileChange}
            required
          />
        </div>

        <div style={{ marginTop: "15px" }}>
          <button type="submit">Add Product</button>{" "}
          <Link to="/products">Cancel</Link>
        </div>

      </form>
    </div>
  );
}

export default AddProduct;
