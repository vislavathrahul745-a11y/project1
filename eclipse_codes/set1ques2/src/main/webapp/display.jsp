
<%@ page import="java.sql.*" %>

<%@ include file="db.jsp" %>


<html>

<body>


<h2>Employee Records</h2>


<table border="1">


<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Department</th>

</tr>



<%

Statement st=con.createStatement();


ResultSet rs=
st.executeQuery("select * from employees");



while(rs.next())

{


%>


<tr>


<td>
<%=rs.getInt("emp_id")%>
</td>


<td>
<%=rs.getString("emp_name")%>
</td>


<td>
<%=rs.getString("email")%>
</td>


<td>
<%=rs.getString("department")%>
</td>


</tr>


<%


}


%>



</table>


</body>

</html>