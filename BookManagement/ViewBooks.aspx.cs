using System;
using System.Collections.Generic;
using System.Configuration;
using System.Data;
using System.Data.SqlClient;
using System.Linq;
using System.Web;
using System.Web.UI;
using System.Web.UI.WebControls;

namespace BookManagement
{
    public partial class ViewBooks : System.Web.UI.Page
    {
        protected void Page_Load(object sender, EventArgs e)
        {
            if(!IsPostBack)
            {
                loadBooks();
            }
        }

        protected void loadBooks()
        {
            string connStr = ConfigurationManager.ConnectionStrings["PracticeConn"].ConnectionString;
            using (SqlConnection conn = new SqlConnection(connStr))
            {
                SqlDataAdapter da=new SqlDataAdapter("select * from Book order by addDate desc", conn);
                DataTable dt= new DataTable();
                da.Fill(dt);

                gvBooks.DataSource = dt;
                gvBooks.DataBind();

                lblCount.Text = dt.Rows.Count.ToString();

            }
        }
        
        protected void gvBooks_RowCommand(object sender, GridViewCommandEventArgs e)
        {
            int index = Convert.ToInt32(e.CommandArgument);
            int bookId = Convert.ToInt32(gvBooks.DataKeys[index].Value);

            if (e.CommandName == "DeleteBook")
            {
                string connStr = ConfigurationManager.ConnectionStrings["PracticeConn"].ConnectionString;
                using (SqlConnection conn = new SqlConnection(connStr))
                {
                    SqlCommand cmd = new SqlCommand("delete from Book where id=@BookId", conn);
                    cmd.Parameters.AddWithValue("@BookId", bookId);

                    conn.Open();
                    cmd.ExecuteNonQuery();
                    conn.Close();
                }

                loadBooks();
            }
            else if (e.CommandName == "EditBook")
            {
                Response.Redirect("Edit.aspx?id=" + bookId);
            }
        }
    }
}