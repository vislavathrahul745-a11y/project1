<%@ include file="db.jsp" %>

<%

String empid = request.getParameter("empid");

String empname = request.getParameter("empname");

String dept = request.getParameter("dept");

String email = request.getParameter("email");


// empty field validation

if(empid.equals("") || empname.equals("") || dept.equals("") || email.equals(""))
{

    out.println("All fields are required");

}

else
{


// duplicate employee id check

PreparedStatement check = 
con.prepareStatement(
"select * from employees where emp_id=?"
);


check.setString(1, empid);


ResultSet rs = check.executeQuery();



if(rs.next())
{

    out.println("Employee ID already exists");

}

else
{


// insert data into table

PreparedStatement ps =
con.prepareStatement(
"insert into employees(emp_id,emp_name,email,department) values(?,?,?,?)"
);



ps.setString(1, empid);

ps.setString(2, empname);

ps.setString(3, email);

ps.setString(4, dept);



ps.executeUpdate();



out.println("Employee Registered Successfully");


}

}


%>