
import java.io.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.servlet.annotation.*;
import java.util.Date;

@WebServlet("/welcome")
public class WelcomServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        String name = request.getParameter("username");

        // Create session
        HttpSession session = request.getSession();
        session.setAttribute("name", name);

        // Store start time
        Date startTime = new Date();
        session.setAttribute("startTime", startTime);

        out.println("<html><body>");

        // Top-right corner time
        out.println("<div style='position:absolute; top:10px; right:10px;'>");
        out.println("Start Time: " + startTime);
        out.println("</div>");

        out.println("<h2> " + name + " </h2>");
      
        

       // out.println("<form action='logout' method='post'>");
        //out.println("<input type='submit' value='Logout'>");
        out.println("</form>");

        out.println("</body></html>");
    }
}

