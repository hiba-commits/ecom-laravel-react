import { useState } from "react";
import axios from "axios";
import { useNavigate } from "react-router-dom";

function Login() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const navigate = useNavigate();

  const handleLogin = async (e) => {
    e.preventDefault();

    try {
      const response = await axios.post(
        "http://localhost/ecom2/public/index.php/api/login",
        {
          email: email,
          password: password
        }
      );

      // save token in browser
      const token = response.data.token;
      localStorage.setItem("auth_token", token);

      // set token for future requests
      axios.defaults.headers.common[
        "Authorization"
      ] = `Bearer ${token}`;

      alert("Login successful!");
      navigate("/products");
    } catch (error) {
      alert("Login failed!");
      console.error(error.response?.data);
    }
  };

  return (
    <div style={{ maxWidth: "400px", margin: "50px auto" }}>
      <h2>Login</h2>

      <form onSubmit={handleLogin}>
        <div>
          <label>Email</label><br />
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            required
          />
        </div>

        <div>
          <label>Password</label><br />
          <input
            type="password"
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            required
          />
        </div>

        <div style={{ marginTop: "15px" }}>
          <button type="submit">Login</button>
        </div>
      </form>
    </div>
  );
}

export default Login;
