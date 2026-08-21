<%@ page import="java.sql.*" %>


<html>

<body>


<%


String name=request.getParameter("name");

String id=request.getParameter("id");

String email=request.getParameter("email");

String dept=request.getParameter("dept");



try{


// Server side validation


if(name==null || id==null || email==null || dept==null)

{

out.println("All fields are required");

return;

}



if(!email.matches("^[A-Za-z0-9+_.-]+@[A-Za-z0-9.-]+$"))

{

out.println("Invalid Email");

return;

}



if(!id.matches("[0-9]+"))

{

out.println("Employee ID should be numeric");

return;

}




// Database Connection


Class.forName("com.mysql.cj.jdbc.Driver");



Connection con=
DriverManager.getConnection(

"jdbc:mysql://localhost:3306/anil",

"root",

"anil"

);




// Check duplicate ID


PreparedStatement check=
con.prepareStatement(

"select * from employees where emp_id=?"

);



check.setInt(1,Integer.parseInt(id));



ResultSet rs=check.executeQuery();



if(rs.next())

{


out.println("Employee ID already exists");


}

else

{


PreparedStatement ps=
con.prepareStatement(

"insert into employees values(?,?,?,?)"

);



ps.setInt(1,Integer.parseInt(id));

ps.setString(2,name);

ps.setString(3,email);

ps.setString(4,dept);



ps.executeUpdate();



out.println("Employee Registered Successfully");


}



con.close();



}

catch(Exception e)

{


out.println(e);


}


%>


<br><br>


<a href="displayEmployee.jsp">

View Employees

</a>



</body>

</html>