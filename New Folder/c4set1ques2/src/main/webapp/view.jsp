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

</tr>



<%


Statement st =
con.createStatement();



ResultSet rs =
st.executeQuery(
"select * from feedback"
);



while(rs.next())

{


%>


<tr>


<td>
<%=rs.getInt("id")%>
</td>


<td>
<%=rs.getString("name")%>
</td>


<td>
<%=rs.getString("email")%>
</td>


<td>
<%=rs.getString("comments")%>
</td>


</tr>


<%

}


%>



</table>


</body>

</html>