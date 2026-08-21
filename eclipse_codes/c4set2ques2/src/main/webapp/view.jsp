<%@ page import="java.sql.*" %>


<%@ include file="db.jsp" %>


<html>

<body>


<h2>All Feedback</h2>


<table border="1">


<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Comments</th>

<th>complaints</th>

</tr>



<%


Statement st =
con.createStatement();



ResultSet rs =
st.executeQuery(
"select * from complaints"
);



while(rs.next())

{


%>


<tr>




<td>
<%=rs.getString("name")%>
</td>


<td>
<%=rs.getString("email")%>
</td>


<td>
<%=rs.getString("comments")%>
</td>

<td>
<%=rs.getString("complainttype") %>
</td>

</tr>


<%

}


%>



</table>


</body>

</html>