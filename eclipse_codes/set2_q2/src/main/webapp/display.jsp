<%@ page import="java.sql.*" %>

<h2>Product List</h2>

<table border="1">
<tr>
    <th>Product Code</th>
    <th>Product Name</th>
    <th>Price</th>
    <th>Quantity</th>
</tr>

<%
Connection con = null;
Statement st = null;

try {
    Class.forName("com.mysql.cj.jdbc.Driver");
    con = DriverManager.getConnection(
        "jdbc:mysql://localhost:3306/inventory_db", "root", "anil"
    );

    st = con.createStatement();
    ResultSet rs = st.executeQuery("SELECT * FROM products");

    while(rs.next()) {
%>
<tr>
    <td><%= rs.getString(1) %></td>
    <td><%= rs.getString(2) %></td>
    <td><%= rs.getDouble(3) %></td>
    <td><%= rs.getInt(4) %></td>
</tr>
<%
    }

} catch(Exception e) {
    out.println(e);
}
%>

</table>