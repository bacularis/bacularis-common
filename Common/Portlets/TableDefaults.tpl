<script>
var TABLE_TRANSLATIONS = {
	lengthMenu: '_MENU_',
	search: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('Search:')%>),
	info: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('Showing _START_ to _END_ of _TOTAL_ entries')%>),
	zeroRecords: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('No matching records found')%>),
	infoFiltered: '(' + $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('filtered from _MAX_ total entries')%>) + ')',
	emptyTable: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('No data available in table')%>),
	buttons: {
		copy: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('Copy')%>),
		colvis: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('Column visibility')%>)
	},
	select: {
		rows: {
			_: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('%d rows selected')%>),
			1: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('1 row selected')%>)
		}
	},
	paginate: {
		first: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('First')%>),
		previous: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('Previous')%>),
		next: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('Next')%>),
		last: $.fn.dataTable.util.escapeHtml(<%=BTranslate::js('Last')%>)
	}
};
$.extend(true, $.fn.dataTable.defaults, {
	language: TABLE_TRANSLATIONS
});
</script>
