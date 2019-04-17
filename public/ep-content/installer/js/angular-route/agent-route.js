 app.config(function($stateProvider, $urlRouterProvider,$locationProvider) {
      
    $stateProviderRef = $stateProvider;

    $stateProvider
         .state('dashboard', {
            url: '/dashboard',
            templateUrl: window.configtn.routes[0].dashboard,
            controller:'dashboardCtrl'
        })
         .state('newticket', {
            url: '/newticket',
            templateUrl: window.configtn.routes[1].newticket,
            controller:'CreateTicketAgent'
        })
         .state('tickets', {
            url: '/tickets',
            templateUrl: window.configtn.routes[2].tickets,
            controller:'ticketsCtrl'
        })
         .state('mytickets', {
            url: '/mytickets',
            templateUrl: window.configtn.routes[3].mytickets,
            controller:'ticketsCtrl'
        })
         .state('unassigned', {
            url: '/unassigned',
            templateUrl: window.configtn.routes[4].unassigned,
            controller:'ticketsCtrl'
        })
         .state('overdue', {
            url: '/overdue',
            templateUrl: window.configtn.routes[5].overdue,
            controller:'ticketsCtrl'
        })
         .state('followup', {
            url: '/followup',
            templateUrl: window.configtn.routes[6].followup,
            controller:'ticketsCtrl'
        })
         .state('approval', {
            url: '/approval',
            templateUrl: window.configtn.routes[7].approval,
            controller:'ticketsCtrl'
        })
         .state('closed', {
            url: '/closed',
            templateUrl: window.configtn.routes[8].closed,
            controller:'ticketsCtrl'
        })
         .state('trash', {
            url: '/trash',
            templateUrl: window.configtn.routes[9].trash,
            controller:'ticketsCtrl'
        })
         .state('user', {
            url: '/user',
            templateUrl: window.configtn.routes[10].user
        })
         .state('organizations', {
            url: '/organizations',
            templateUrl: window.configtn.routes[11].organizations
        })
         .state('list', {
            url: '/canned/list',
            templateUrl: window.configtn.routes[12].list,
            controller:function(){
                $(function() {
                         $("#example1").dataTable();
                });
            }
        })
         .state('comment', {
            url: '/comment',
            templateUrl: window.configtn.routes[13].comment
        })
         .state('userExport', {
            url: '/userExport',
            templateUrl: window.configtn.routes[14].userExport,
            controller:function(){
                $(function () {

                    var start = moment().subtract(29, 'days');
                    var end = moment();

                    function cb(start, end) {
                         $('#reportrange span').html(start.format('YYYY-MM-DD') + ' : ' + end.format('YYYY-MM-DD'));
                    }

                   $('#reportrange').daterangepicker({
                       startDate: start,
                       endDate: end,
                       ranges: {
                            'Today': [moment(), moment()],
                            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                            'This Month': [moment().startOf('month'), moment().endOf('month')],
                            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                        }
                     }, cb);

                   cb(start, end);

               });
            }
        })
         .state('userCreate', {
            url: '/userCreate',
            templateUrl: window.configtn.routes[15].userCreate
        })
         .state('organizationCreate', {
            url: '/organizationCreate',
            templateUrl: window.configtn.routes[16].organizationCreate
        });
     $urlRouterProvider.otherwise(function ($injector) {
        var $state = $injector.get('$state');
        if(window.segment=='/agent'){
           $state.go('dashboard');
        }
    });
     /*$urlRouterProvider.otherwise("/dashboard");*/
     //$locationProvider.html5Mode(true).hashPrefix('!');

 });