<%@ Page Language="C#" AutoEventWireup="true" CodeBehind="ViewBooks.aspx.cs" Inherits="BookManagement.ViewBooks" %>

<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">
<head runat="server">
    <title>All books</title>
</head>
<body>
    <form id="form1" runat="server">
        <h2>
            All Books
            (<asp:Label ID="lblCount" runat="server" />)
        </h2>

        <asp:HyperLink NavigateUrl="Default.aspx" runat="server"> Add new book </asp:HyperLink>

        <asp:GridView ID="gvBooks" runat="server" DataKeyNames="Id" AutoGenerateColumns="false" OnRowCommand="gvBooks_RowCommand">
            <Columns>
                <asp:BoundField DataField="Id" HeaderText="Id" />
                <asp:BoundField DataField="Title" HeaderText="Title" />
                <asp:BoundField DataField="Author" HeaderText="Author" />
                <asp:BoundField DataField="Genre" HeaderText="Genre" />
                <asp:BoundField DataField="Yr" HeaderText="Year" />

                <asp:ButtonField CommandName="DeleteBook" Text="Delete" ButtonType="Link" />
                <asp:ButtonField CommandName="EditBook" Text="Update" ButtonType="Link" />

            </Columns>
        </asp:GridView>

    </form>
</body>
</html>
