import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.servlet.annotation.WebServlet;
import java.io.*;

@WebServlet("/check")
public class AgeServlet extends HttpServlet {

    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws IOException {

        // Get values
        String name = request.getParameter("username");
        int age = Integer.parseInt(request.getParameter("age"));

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        out.println("<html><body>");

        // Condition check
        if (age < 18) {
            out.println("<h2>Hello " + name + ", you are not authorized to visit this site</h2>");
        } else {
            out.println("<h2>Welcome " + name + " to this site</h2>");
        }

        out.println("</body></html>");
    }
}
