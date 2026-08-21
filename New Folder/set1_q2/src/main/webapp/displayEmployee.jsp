<%@ page import="java.sql.*" %>


<html>


<body>


<h2>Employee Details</h2>



<table border="1">


<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Department</th>


</tr>



<%


try{


Class.forName("com.mysql.cj.jdbc.Driver");



Connection con=
DriverManager.getConnection(

"jdbc:mysql://localhost:3306/employees",

"root",

"anil"

);



Statement st=con.createStatement();



ResultSet rs=
st.executeQuery(
"select * from employees"
);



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



con.close();


}

catch(Exception e)

{

out.println(e);

}


%>



</table>


</body>


</html>