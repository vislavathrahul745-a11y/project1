<%@ page import="java.sql.*" %>

<%@ include file="db.jsp" %>


<html>

<body>


<h2>Product Inventory</h2>


<table border="1">


<tr>

<th>Code</th>
<th>Name</th>
<th>Price</th>
<th>Quantity</th>

</tr>



<%

Statement st=con.createStatement();


ResultSet rs=
st.executeQuery("select * from products");



while(rs.next())
{


%>


<tr>


<td>
<%=rs.getString("product_code")%>
</td>


<td>
<%=rs.getString("product_name")%>
</td>


<td>
<%=rs.getDouble("price")%>
</td>


<td>
<%=rs.getInt("quantity")%>
</td>


</tr>


<%


}


%>


</table>


</body>

</html>