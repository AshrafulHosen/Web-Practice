using System;
using System.Collections.Generic;
using System.Configuration;
using System.Data.SqlClient;
using System.Linq;
using System.Web;
using System.Web.UI;
using System.Web.UI.WebControls;

namespace BookManagement
{
    public partial class Edit : System.Web.UI.Page
    {
        protected void Page_Load(object sender, EventArgs e)
        {
            if (!IsPostBack)
            {
                string idStr = Request.QueryString["id"];

                if(string.IsNullOrEmpty(idStr))
                {
                    Response.Redirect("ViewBooks.aspx");
                    return;
                }

                int bookId = Convert.ToInt32(idStr);

                string connStr = ConfigurationManager.ConnectionStrings["PracticeConn"].ConnectionString;
                using (SqlConnection conn = new SqlConnection(connStr))
                {
                    SqlCommand cmd = new SqlCommand("select * from book where id=@Id", conn);
                    cmd.Parameters.AddWithValue("@Id", bookId);

                    conn.Open();
                    SqlDataReader dr = cmd.ExecuteReader();

                    if(dr.Read())
                    {
                        txtTitle.Text = dr["Title"].ToString();
                        txtAuthor.Text = dr["Author"].ToString();
                        txtGenre.Text = dr["Genre"].ToString();
                        txtYear.Text = dr["yr"].ToString();

                        hfBookId.Value = dr["id"].ToString();
                    }
                    else
                    {
                        Response.Redirect("ViewBooks.aspx");
                    }

                    conn.Close();
                }
            }
        }

        protected void btnUpdate_Click(object sender,EventArgs e)
        {
            int bookId = Convert.ToInt32(hfBookId.Value);

            string title = txtAuthor.Text.Trim();
            string author = txtAuthor.Text.Trim();
            string genre = txtGenre.Text.Trim();
            string year = txtYear.Text.Trim();

            string connStr = ConfigurationManager.ConnectionStrings["PracticeConn"].ConnectionString;
            using (SqlConnection conn = new SqlConnection(connStr))
            {
                SqlCommand cmd = new SqlCommand("update book set title=@Title,author=@Author,genre=@Genre,yr=@Year where id=@Id", conn);

                cmd.Parameters.AddWithValue("@Title", title);
                cmd.Parameters.AddWithValue("@Author", author);
                cmd.Parameters.AddWithValue("@Genre", genre);
                cmd.Parameters.AddWithValue("@Year", year);
                cmd.Parameters.AddWithValue("@Id", bookId);

                conn.Open();
                int rows = cmd.ExecuteNonQuery();
                conn.Close();

                if(rows>0)
                {
                    Response.Redirect("ViewBooks.aspx");
                }
            }
        }
    }
}