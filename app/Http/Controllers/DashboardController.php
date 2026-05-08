<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\UserDashboard;
use App\Models\Panel;
use App\Notifications\SystemNotification;



class DashboardController extends Controller
{
    
    private function panelsConfig()
    {
        return [ 
            'sets' => [
                   'Sécurité' => [
                    'http://192.168.1.14:3000/d-solo/anh2ldw/dashboard-sets?orgId=1&panelId=panel-6&theme=light', // div1
                    'http://192.168.1.14:3000/d-solo/anh2ldw/dashboard-sets?orgId=1&panelId=panel-2&theme=light', // div2
                    'http://192.168.1.14:3000/d-solo/anh2ldw/dashboard-sets?orgId=1&panelId=panel-5&theme=light', // div4
                    'http://192.168.1.14:3000/d-solo/anh2ldw/dashboard-sets?orgId=1&panelId=panel-3&theme=light', // div3
                    'http://192.168.1.14:3000/d-solo/anh2ldw/dashboard-sets?orgId=1&from=1348244570271&to=1753721597314&timezone=browser&theme=light&panelId=panel-4&__feature.dashboardSceneSolo=true', // div6
                    'http://192.168.1.14:3000/d-solo/anh2ldw/dashboard-sets?orgId=1&panelId=panel-1&theme=light', // div5
                    
                 ],
                 'Informatique'=>[
                    'http://192.168.1.14:3000/d-solo/anh2ldw/dashboard-sets?orgId=1&panelId=panel-6&theme=light', // div1
                 ]
            ],
            'event' => [
                'Sécurité' => [
                    'http://192.168.1.14:3000/d-solo/anl5cv5/dashboard-des-events?orgId=1&from=1766041772583&to=1766063372583&timezone=browser&theme=light&panelId=panel-2&__feature.dashboardSceneSolo=true', // div1
                    'http://192.168.1.14:3000/d-solo/anl5cv5/dashboard-des-events?orgId=1&from=1766041772583&to=1766063372583&timezone=browser&theme=light&panelId=panel-5&__feature.dashboardSceneSolo=true', // div3
                    'http://192.168.1.14:3000/d-solo/anl5cv5/dashboard-des-events?orgId=1&from=1766041772583&to=1766063372583&timezone=browser&theme=light&panelId=panel-6&__feature.dashboardSceneSolo=true', // div4
                    'http://192.168.1.14:3000/d-solo/anl5cv5/dashboard-des-events?orgId=1&from=1766041772583&to=1766063372583&timezone=browser&theme=light&panelId=panel-3&__feature.dashboardSceneSolo=true', // div5
                    'http://192.168.1.14:3000/d-solo/anl5cv5/dashboard-des-events?orgId=1&from=1766041772583&to=1766063372583&timezone=browser&theme=light&panelId=panel-1&__feature.dashboardSceneSolo=true', // div6
                    'http://192.168.1.14:3000/d-solo/anl5cv5/dashboard-des-events?orgId=1&from=1766041772583&to=1766063372583&timezone=browser&theme=light&panelId=panel-7&__feature.dashboardSceneSolo=true', // div7
                    'http://192.168.1.14:3000/d-solo/anl5cv5/dashboard-des-events?orgId=1&from=1766041772583&to=1766063372583&timezone=browser&theme=light&panelId=panel-4&__feature.dashboardSceneSolo=true', // div8
            ],
            
            ],
            'rules' =>[
                'Sécurité' =>[
                    'http://192.168.1.14:3000/d-solo/ankhxgg/dashboard-rules?orgId=1&panelId=2&theme=light&kiosk',
                    'http://192.168.1.14:3000/d-solo/ankhxgg/dashboard-rules?orgId=1&panelId=3&theme=light&kiosk',
                    'http://192.168.1.14:3000/d-solo/ankhxgg/dashboard-rules?orgId=1&panelId=6&theme=light&kiosk',
                    'http://192.168.1.14:3000/d-solo/ankhxgg/dashboard-rules?orgId=1&panelId=1&theme=light&kiosk',
                    'http://192.168.1.14:3000/d-solo/ankhxgg/dashboard-rules?orgId=1&panelId=10&theme=light&kiosk',
                    'http://192.168.1.14:3000/d-solo/ankhxgg/dashboard-rules?orgId=1&panelId=9&theme=light&kiosk',
                    'http://192.168.1.14:3000/d-solo/ankhxgg/dashboard-rules?orgId=1&panelId=7&theme=light&kiosk',
                    'http://192.168.1.14:3000/d-solo/ankhxgg/dashboard-rules?orgId=1&panelId=4&theme=light&kiosk',

                ]
                ],
        'saved-search' => [
                'Sécurité' => [
                    'Total Search Groups' => 'http://192.168.1.24/opensearch/app/visualize#/edit/1eeeb260-2cf7-11f1-bc65-cb7d8c3a7560?embed=true&_g=(filters:!(),refreshInterval:(pause:!t,value:0),time:(from:now-15w,to:now))&_a=(filters:!(),linked:!f,query:(language:kuery,query:\'\'),uiState:(),vis:(aggs:!((enabled:!t,id:\'1\',params:(),schema:metric,type:count)),params:(type:metric),title:\'Total Search group\',type:metric))',
                    'Service Status Monitor' => 'http://192.168.1.24/opensearch/app/visualize#/edit/65855cd0-2e7b-11f1-bc65-cb7d8c3a7560?embed=true&_g=(filters:!(),refreshInterval:(pause:!t,value:0),time:(from:now-15w,to:now))&_a=(filters:!(),linked:!f,query:(language:kuery,query:\'status:%20%22RUNNING%22\'),uiState:(),vis:(aggs:!((enabled:!t,id:\'1\',params:(customLabel:\'App Running\'),schema:metric,type:count)),params:(type:metric),title:\'Service Status Monitor\',type:metric))',
                    'Reference Sets Usage Gauge' => 'http://192.168.1.24/opensearch/app/visualize#/edit/d8dba5e0-2c2d-11f1-bc65-cb7d8c3a7560?embed=true&_g=(filters:!(),refreshInterval:(pause:!t,value:0),time:(from:now-15m,to:now))&_a=(filters:!(),linked:!f,query:(language:kuery,query:\'*\'),uiState:(),vis:(aggs:!((enabled:!t,id:\'1\',params:(field:number_of_elements),schema:metric,type:avg)),params:(type:metric)),title:\'Reference%20Sets%20Usage%20Gauge\',type:metric)',
                    'Documentation Health Check' => 'http://192.168.1.24/opensearch/app/visualize#/edit/a942a9f0-2d09-11f1-bc65-cb7d8c3a7560?embed=true&_g=(filters:!(),refreshInterval:(pause:!t,value:0),time:(from:now-15w,to:now))&_a=(filters:!(),linked:!f,query:(language:kuery,query:\'\'),uiState:(),vis:(aggs:!((enabled:!t,id:\'1\',params:(customLabel:\'Groups with Description\'),schema:metric,type:count)),params:(type:gauge),title:\'Documentation Health Check\',type:gauge))',
                    'SOC Search Library' => 'http://192.168.1.24/opensearch/app/visualize#/edit/08ad0610-2cf6-11f1-bc65-cb7d8c3a7560?embed=true&_g=(filters:!(),refreshInterval:(pause:!t,value:0),time:(from:now-15w,to:now))&_a=(filters:!(),linked:!f,query:(language:kuery,query:\'\'),uiState:(),vis:(aggs:!((enabled:!t,id:\'1\',params:(),schema:metric,type:count),(enabled:!t,id:\'2\',params:(customLabel:\'Group Type\',field:is_system,missingBucket:!f,missingBucketLabel:Missing,order:desc,orderBy:\'1\',otherBucket:!f,otherBucketLabel:Other,size:5),schema:segment,type:terms)),params:(type:pie),title:\'SOC Search Library\',type:pie))',
                    'Global Localization Status' => 'http://192.168.1.24/opensearch/app/visualize#/edit/824648f0-2e7d-11f1-bc65-cb7d8c3a7560?embed=true&_g=(filters:!(),refreshInterval:(pause:!t,value:0),time:(from:now-15w,to:now))&_a=(filters:!(),linked:!f,query:(language:kuery,query:\'\'),uiState:(),vis:(aggs:!((enabled:!t,id:\'1\',params:(customLabel:Total),schema:metric,type:count),(enabled:!t,id:\'2\',params:(field:app_name.keyword,size:5),schema:segment,type:terms)),params:(type:histogram),title:\'Global Localization Status\',type:histogram))',
                    // 'Top Group Owners' => 'http://192.168.1.24/opensearch/app/visualize#/edit/b566dbb0-2cf6-11f1-bc65-cb7d8c3a7560?embed=true&_g=(filters:!(),refreshInterval:(pause:!t,value:0),time:(from:now-15w,to:now))&_a=(filters:!(),linked:!f,query:(language:kuery,query:\'\'),uiState:(),vis:(aggs:!((enabled:!t,id:\'1\',params:(customLabel:\'Number Of search\'),schema:metric,type:count),(enabled:!t,id:\'2\',params:(field:owner,size:5),schema:segment,type:terms)),params:(type:horizontal_bar),title:\'Top Group Owners\',type:horizontal_bar))',
                   
                    'Owner-to-Group Ownership Matrix' => 'http://192.168.1.24/opensearch/app/visualize#/edit/71ddb3b0-2d04-11f1-bc65-cb7d8c3a7560?embed=true&_g=(filters:!(),refreshInterval:(pause:!t,value:0),time:(from:now-15w,to:now))&_a=(filters:!(),linked:!f,query:(language:kuery,query:\'\'),uiState:(),vis:(aggs:!((enabled:!t,id:\'1\',params:(),schema:metric,type:count),(enabled:!t,id:\'2\',params:(field:owner,size:5),schema:segment,type:terms),(enabled:!t,id:\'3\',params:(field:group_name,size:5),schema:group,type:terms)),params:(type:heatmap),title:\'Owner-to-Group Ownership Matrix\',type:heatmap))',
                    
                ],
            ],
        'offenses' => [
                'Sécurité' => [
                    'http://192.168.1.14:3000/d-solo/adkwh5h/dashboard-des-offenses?orgId=1&from=1765773121307&to=1765794721307&timezone=browser&theme=light&panelId=panel-1&__feature.dashboardSceneSolo=true',
                    'http://192.168.1.14:3000/d-solo/adkwh5h/dashboard-des-offenses?orgId=1&from=1765530496414&to=1765552096414&timezone=browser&theme=light&panelId=panel-3&__feature.dashboardSceneSolo=true',
                    'http://192.168.1.14:3000/d-solo/adkwh5h/dashboard-des-offenses?orgId=1&from=1765530496414&to=1765552096414&timezone=browser&theme=light&panelId=panel-7&__feature.dashboardSceneSolo=true',
                    'http://192.168.1.14:3000/d-solo/adkwh5h/dashboard-des-offenses?orgId=1&from=1765530496414&to=1765552096414&timezone=browser&theme=light&panelId=panel-5&__feature.dashboardSceneSolo=true',
                    'http://192.168.1.14:3000/d-solo/adkwh5h/dashboard-des-offenses?orgId=1&from=1765530496414&to=1765552096414&timezone=browser&theme=light&panelId=panel-4&__feature.dashboardSceneSolo=true',
                    'http://192.168.1.14:3000/d-solo/adkwh5h/dashboard-des-offenses?orgId=1&from=1766392055968&to=1766413655968&timezone=browser&theme=light&panelId=panel-9&__feature.dashboardSceneSolo=true',
                    'http://192.168.1.14:3000/d-solo/adkwh5h/dashboard-des-offenses?orgId=1&from=1766392055968&to=1766413655968&timezone=browser&theme=light&panelId=panel-2&__feature.dashboardSceneSolo=true',
                ]
                ],
        'offenses-map'=>[
            'Sécurité'=>[
                "http://192.168.1.14:3000/d-solo/anxc428/geomap?orgId=1&from=1768185857181&to=1768207457181&timezone=browser&theme=light&panelId=panel-4&__feature.dashboardSceneSolo=true",
                "http://192.168.1.14:3000/d-solo/anxc428/geomap?orgId=1&from=1768185857181&to=1768207457181&timezone=browser&theme=light&panelId=panel-5&__feature.dashboardSceneSolo=true",
                "http://192.168.1.14:3000/d-solo/anxc428/geomap?orgId=1&from=1768185857181&to=1768207457181&timezone=browser&theme=light&panelId=panel-6&__feature.dashboardSceneSolo=true" ,
                "http://192.168.1.14:3000/d-solo/anxc428/geomap?orgId=1&from=1768185857181&to=1768207457181&timezone=browser&theme=light&panelId=panel-7&__feature.dashboardSceneSolo=true",
                "http://192.168.1.14:3000/d-solo/anxc428/geomap?orgId=1&from=1768185857181&to=1768207457181&timezone=browser&theme=light&panelId=panel-1&__feature.dashboardSceneSolo=true",
                "http://192.168.1.14:3000/d-solo/anxc428/geomap?orgId=1&from=1768185857181&to=1768207457181&timezone=browser&theme=light&panelId=panel-3&__feature.dashboardSceneSolo=true"
            ]
        ]
    

        ];
    }
public function create()
{
    $employee = Auth::user();

    // حيدنا أي فلتر ديال client_id أو employee_id باش يكونو الـ Panels عموميين
    $panels = \App\Models\Panel::where('active', true)
                ->orderBy('module')
                ->orderBy('category')
                ->get()
                ->groupBy(['module', 'category']);

    return view('dashboards.create', compact('panels'));
}



   
public function show(Request $request, $type)
{
    $user = Auth::user();
    $userId = $request->query('user_id');

    
    if ($user->role === 'admin' && $userId) {
        $targetEmployee = Employee::findOrFail($userId);
    } else {
        $targetEmployee = $user;
    }

    
    if ($user->role !== 'admin' && $targetEmployee->client_id !== $user->client_id) {
        abort(403, "Accès interdit à ce dashboard");
    }

    $config = $this->panelsConfig();
    
    $panels = [];
    if (isset($config[$type])) {
        foreach ($config[$type] as $deptPanels) {
            $panels = array_merge($panels, $deptPanels);
        }
    }

    $panels = array_unique($panels);

    return view("dashboards.$type", compact('panels', 'type'));
}



public function saveCustomLayout(Request $request)
{
    try {
        $user = Auth::user();

        
        if (!$user) {
            return response()->json(['error' => 'Veuillez vous connecter'], 401);
        }

        
        $newDashboard = \App\Models\UserDashboard::create([
            'user_id'     => $user->id,
            'client_id'   => $user->client_id, 
            'layout'      => $request->layout,
            'name'        => $request->name,
            'description' => $request->description
        ]);
        
$admins = Employee::where('client_id', $user->client_id)
                  ->whereIn('role', ['admin','superadmin'])
                  ->get();

$message = "User {$user->name} created a new dashboard: {$request->name}";
$icon = "bx-layout";

foreach ($admins as $admin) {
    $admin->notify(new SystemNotification($message, $icon, $admin->client_id));
}


        return response()->json([
            'message' => 'Dashboard enregistré !',
            'dashboard_id' => $newDashboard->id
        ]);

    } catch (\Exception $e) {
        return response()->json(['error' => 'Erreur: ' . $e->getMessage()], 500);
    }
}
public function deleteDashboard($id)
{
    $user = Auth::user();

    
    $dashboard = \App\Models\UserDashboard::findOrFail($id);

    
    if ($user->role === 'superadmin') {
        
    } elseif (in_array($user->role, ['admin', 'admin_client'])) {
        
        if ($dashboard->client_id !== $user->client_id) {
            abort(403, 'Unauthorized action.');
        }
    } else {
        abort(403, 'Unauthorized action.');
    }

    
    $dashboardName = $dashboard->name;
    $targetClientId = $dashboard->client_id;

    
    $dashboard->delete();

    
    $adminsToNotify = \App\Models\Employee::where('client_id', $targetClientId)
                        ->whereIn('role', ['admin', 'superadmin', 'admin_client'])
                        ->get();

    $message = "The dashboard '{$dashboardName}' has been deleted by {$user->name}.";
    $icon = "bx-trash";

    foreach ($adminsToNotify as $admin) {
        
        $admin->notify(new \App\Notifications\SystemNotification($message, $icon, $targetClientId));
    }

    return back()->with('success', translate('Dashboard deleted successfully!'));
}


public function viewCustom($id)
{

    $dashboard = \App\Models\UserDashboard::findOrFail($id);

    return view('dashboards.view_custom', compact('dashboard'));
}
}
