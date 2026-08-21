import java.io.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.servlet.annotation.WebServlet;

@WebServlet("/loginpage")
public class loginpage extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response) throws IOException {

        String name = request.getParameter("user");
        String pass = request.getParameter("pass");

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        if(name != null && pass != null &&
           name.trim().equals("admin") &&
           pass.trim().equals("1234")) {

            out.println("<h2>Login Successful</h2>");
        } else {
            out.println("<h2>Invalid Login</h2>");
        }
    }
}
