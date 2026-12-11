
// Exercise 7: AJAX - Attendance Statistics
// Implemented by: [Khatouti Hana Hadil / Moali Maria]


$(document).ready(function() {

    $("#session").change(function() {

        var id = $(this).val();

        if (id != "") {

            $.ajax({
                url: "getStatistics.php",
                type: "GET",
                data: { session_id: id },
                dataType: "json",

                success: function(response) {
                    $("#result").html(
                        "Present: " + response.present + "<br>" +
                        "Absent: " + response.absent + "<br>" +
                        "Participated: " + response.participated
                    );
                },

                error: function() {
                    $("#result").html("Error loading statistics.");
                }
            });

        } else {
            $("#result").html("");
        }

    });

});
