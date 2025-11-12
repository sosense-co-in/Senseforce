am4core.ready(function () {

    // Themes begin
    am4core.useTheme(am4themes_spiritedaway);
    am4core.useTheme(am4themes_animated);

    // Themes end

    let chart = am4core.create("chartdiv", am4charts.SlicedChart);

    chart.dataSource.url = "/dashboard/getFunnelData";

    let series = chart.series.push(new am4charts.FunnelSeries());
    series.dataFields.value = "value";
    series.dataFields.category = "name";

    var fillModifier = new am4core.LinearGradientModifier();
    fillModifier.brightnesses = [-0.5, 1, -0.5];
    fillModifier.offsets = [0, 0.5, 1];
    series.slices.template.fillModifier = fillModifier;
    series.alignLabels = true;

    series.labels.template.text = "{category}: [bold]{value}[/]";

}); // end am4core.ready()

am4core.ready(function () {

    am4core.useTheme(am4themes_animated);     // Themes begin

    var chart = am4core.create("calls-created", am4charts.XYChart);       // Themes end    // Create chart instance
    chart.dataSource.url = "/dashboard/getCallReport";


    // Create axes

    var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
    categoryAxis.dataFields.category = "month";
    categoryAxis.renderer.grid.template.location = 0;
    categoryAxis.renderer.minGridDistance = 30;

    // categoryAxis.renderer.labels.template.adapter.add("dy", function(dy, target) {
    //   if (target.dataItem && target.dataItem.index & 2 == 2) {
    //     return dy + 25;
    //   }
    //   return dy;
    // });

    var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());

    // Create series
    var series = chart.series.push(new am4charts.ColumnSeries());
    series.dataFields.valueY = "calls";
    series.dataFields.categoryX = "month";
    series.name = "calls";
    series.columns.template.tooltipText = "{categoryX}: [bold]{valueY}[/]";
    series.columns.template.fillOpacity = .8;

    var columnTemplate = series.columns.template;
    columnTemplate.strokeWidth = 2;
    columnTemplate.strokeOpacity = 1;

}); // end am4core.ready()
//fetch meetings

$(function () {
    var priorityClass = {
        'High': 'label-danger',
        'Low': 'label-primary',
        'Normal': 'label-success',
    };
    $.ajax({
        url: '/dashboard/getMeetings',
        type: 'GET',
        success: result => {
            // console.log(result.length);
            // result.length
            if (result.length > 0) {
                result.map(meet => {
                    const start = new Date(meet.start)
                    const end = new Date(meet.end)
                    var template = `<div class="row ">
                                        <div class="col-auto pt-4 p-r-0">
                                            <i class="feather icon-calendar bg-simple-c-pink feed-icon"></i>
                                        </div>
                                        <div class="col">
                                            <h6 class="m-b-5"><strong><a href="/meetings/${meet.id}">${meet.subject}</a></strong>  <span class="float-right pcoded-badge label  label-success">${meet.status}</span></h6>
                                            <p class=" m-b-0">On <strong> ${start.toDateString()}</strong> From <strong>${start.toLocaleTimeString()}</strong> to <strong> ${end.toLocaleTimeString()}</strong> at ${meet.location}</p>
                                            <p class=" m-b-0">With <a href="/contact/${meet.meetingable_id}"> ${meet.meetingable.salutation} ${meet.meetingable.first_name} ${meet.meetingable.last_name}</a> related to <strong> ${meet.account.name}</strong> </p>
                                        </div>
                                    </div><hr>`
                    $('#meeting-list').append(template);
                })
            } else {
                $('#meeting-list').append('No meeting found');
            }

        },
        error: err => { console.log(err); }
    })

    //get tasks
    $.ajax({
        url: '/dashboard/getTasks',
        type: 'GET',
        success: result => {
            console.log(result);
            // result.length
            if (result.length > 0) {
                result.map(task => {
                    const dueDate = new Date(task.due_date)

                    var template = `<div class="row ">
                                        <div class="col-auto pt-4 p-r-0">
                                            <a href="/task-status/${task.id}" data-toggle="tooltip" data-original-title="Mark as complete" ><i class="feather ${(task.status == 'Open') ? 'icon-x bg-simple-c-pink' : 'icon-check bg-simple-c-yellow'} feed-icon"></i></a>
                                        </div>
                                        <div class="col">
                                            <h6 class="m-b-5"><strong><a href="/tasks/${task.id}">${task.subject}</a></strong><span class=" pcoded-badge ml-2 label ${priorityClass[task.priority]}">${task.priority}</span> <span class="float-right label  label-inverse-warning">${task.status}</span></h6>
                                            <p class=" m-b-0">With <a href="/contact/${task.taskable_id}"> ${task.taskable.salutation} ${task.taskable.first_name} ${task.taskable.last_name}</a> related to <strong>${task.taskable.account.name} </strong> </p>
                                            <p class="text-danger"><i> Due on <strong>${dueDate.toDateString()}</strong></i></p>
                                            </div>
                                    </div><hr>
                                    `
                    $('#task-list').append(template);
                    $(function () { $('[data-toggle="tooltip"]').tooltip() })
                })
            } else {
                $('#task-list').append('No meeting found');
            }

        },
        error: err => { console.log(err); }
    })
    
    
});
$(function () {
        $('.todo-checkbox').on('click', function () {
            let isChecked = $(this).is(':checked');
            let id = $(this).attr('id');
            console.log(id);
            if (isChecked) {
                $(this).parent().addClass('done-task');
                isChecked = 1;
                updateTodo(isChecked, id);
            } else {
                isChecked = 0;
                $(this).parent().removeClass('done-task');
                updateTodo(isChecked, id);
            }
        })
    });

    function updateTodo(status, id) {
        $.ajax({
            type: 'GET',
            url: `todo/status/${id}`,
            data: {
                'status': status
            },
            success: function (res) {
                console.log(res);
                if (res.success) {
                    let msg = res.message;
                    // Swal.fire(
                    //     'Good job!',
                    //     msg,
                    //     'success'
                    // )

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong!',
                    })
                }
            },
            error: function (err) {
                console.log(err);
                // Swal.fire({
                //     icon: 'error',
                //     title: 'Oops...',
                //     text: 'Something went wrong!',
                // })
            }
        });
    }
//opportunnities created
// am4core.ready(function() {

//     // Themes begin
//     am4core.useTheme(am4themes_frozen);
//     // Themes end



//     var chart = am4core.create('oppts-created', am4charts.XYChart)
//     chart.colors.step = 2;

//     chart.legend = new am4charts.Legend()
//     chart.legend.position = 'top'
//     chart.legend.paddingBottom = 20
//     chart.legend.labels.template.maxWidth = 95

//     var xAxis = chart.xAxes.push(new am4charts.CategoryAxis())
//     xAxis.dataFields.category = 'category'
//     xAxis.renderer.cellStartLocation = 0.1
//     xAxis.renderer.cellEndLocation = 0.9
//     xAxis.renderer.grid.template.location = 0;

//     var yAxis = chart.yAxes.push(new am4charts.ValueAxis());
//     yAxis.min = 0;

//     function createSeries(value, name) {
//         var series = chart.series.push(new am4charts.ColumnSeries())
//         series.dataFields.valueY = value
//         series.dataFields.categoryX = 'category'
//         series.name = name
//         series.columns.template.tooltipText = "{categoryX}: [bold]{valueY}[/]";
//         series.columns.template.fillOpacity = .8;

//         series.events.on("hidden", arrangeColumns);
//         series.events.on("shown", arrangeColumns);

//         var bullet = series.bullets.push(new am4charts.LabelBullet())
//         bullet.interactionsEnabled = false
//         bullet.dy = 30;
//         bullet.label.text = '{valueY}'
//         bullet.label.fill = am4core.color('#ffffff')

//         return series;
//     }

//     chart.dataSource.url = "/dashboard/getOpptReport";

//     createSeries('universe', 'Universe');
//     createSeries('market', 'Market');
//     createSeries('working', 'Working');
//     createSeries('buying', 'Buying');

//     function arrangeColumns() {

//         var series = chart.series.getIndex(0);

//         var w = 1 - xAxis.renderer.cellStartLocation - (1 - xAxis.renderer.cellEndLocation);
//         if (series.dataItems.length > 1) {
//             var x0 = xAxis.getX(series.dataItems.getIndex(0), "categoryX");
//             var x1 = xAxis.getX(series.dataItems.getIndex(1), "categoryX");
//             var delta = ((x1 - x0) / chart.series.length) * w;
//             if (am4core.isNumber(delta)) {
//                 var middle = chart.series.length / 2;

//                 var newIndex = 0;
//                 chart.series.each(function(series) {
//                     if (!series.isHidden && !series.isHiding) {
//                         series.dummyData = newIndex;
//                         newIndex++;
//                     }
//                     else {
//                         series.dummyData = chart.series.indexOf(series);
//                     }
//                 })
//                 var visibleCount = newIndex;
//                 var newMiddle = visibleCount / 2;

//                 chart.series.each(function(series) {
//                     var trueIndex = chart.series.indexOf(series);
//                     var newIndex = series.dummyData;

//                     var dx = (newIndex - trueIndex + middle - newMiddle) * delta

//                     series.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
//                     series.bulletsContainer.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
//                 })
//             }
//         }
//     }

//     }); // end am4core.ready()
