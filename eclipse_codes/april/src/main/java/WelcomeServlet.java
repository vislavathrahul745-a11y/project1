import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.servlet.annotation.WebServlet;
import java.io.*;
import java.util.Date;

@WebServlet("/welcome")
public class WelcomeServlet extends HttpServlet {

    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws IOException {

        // Get name from form
        String name = request.getParameter("username");

        // Create session
        HttpSession session = request.getSession();
        session.setAttribute("name", name);
        session.setAttribute("startTime", new Date());

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        Date startTime = (Date) session.getAttribute("startTime");

        out.println("<html><body>");

        // Top-right corner time
        out.println("<div style='position:absolute; top:10px; right:10px;'>");
        out.println("Start Time: " + startTime);
        out.println("</div>");

        // Welcome message
        out.println("<h2>Hello " + name + "</h2>");

        // Logout button
        out.println("<form action='logout' method='get'>");
        out.println("<input type='submit' value='Logout'>");
        out.println("</form>");

        out.println("</body></html>");
    }
}