

import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import java.io.IOException;
import java.io.*;
import java.math.*;


/**
 * Servlet implementation class lab2package
 */
@WebServlet("/lab2package")
public class lab2package extends HttpServlet {
	private static final long serialVersionUID = 1L;
       
 
	public void doPost(HttpServletRequest req, HttpServletResponse res) throws ServletException, IOException {
		PrintWriter out=res.getWriter();
		res.setContentType("text/html");
		String name=req.getParameter("name");
		String a=req.getParameter("age");
		Integer age=Integer.parseInt(a);
		if(age<18) {
			out.print("<h1>name:"+name+"not eligible because of having age" +age+"</h1>");
		}
		else {
			out.print("<h1>name:"+name+ "eligible because of having age" +age+"</h1>");
		}

	}

}
