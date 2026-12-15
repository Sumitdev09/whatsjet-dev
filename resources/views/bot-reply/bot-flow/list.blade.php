@extends('layouts.app', ['title' => __tr('Bot Flows')])
@section('content')
@include('users.partials.header', [
'title' => __tr('Bot Flows'),
'description' => '',
'class' => 'col-lg-7'
])
<div class="container-fluid mt-lg--6">
    <div class="row">
        @if(hasVendorAccess('manage_bot_replies', 'add_edit_bot_flows'))
        <div class="col-xl-12 mb-3">
            <div class="float-right">
                <button type="button" class="lw-btn btn btn-primary wj-add-flow" data-toggle="modal" data-target="#lwAddNewBotFlow">
                    <svg class="ji" aria-hidden="true"><use href="#j-plus"/></svg> {{ __tr('New flow') }}
                </button>
            </div>
        </div>
        @endif
        <!-- Add New Bot Flow Modal -->
        <x-lw.modal id="lwAddNewBotFlow" :header="__tr('Add New Bot Flow')" :hasForm="true">
            <!--  Add New Bot Flow Form -->
            <x-lw.form id="lwAddNewBotFlowForm" :action="route('vendor.bot_reply.bot_flow.write.create')"
                :data-callback-params="['modalId' => '#lwAddNewBotFlow', 'datatableId' => '#lwBotFlowList']"
                data-callback="appFuncs.modelSuccessCallback">
                <!-- form body -->
                <div class="lw-form-modal-body">
                    <!-- form fields form fields -->
                    <!-- Title -->
                    <x-lw.input-field type="text" id="lwTitleField" data-form-group-class="" :label="__tr('Title')"
                        name="title" required="true" minlength="1" maxlength="150" />
                    <!-- /Title -->
                    <!-- Start Trigger -->
                    <x-lw.input-field type="text" id="lwStartTriggerField" data-form-group-class="" :label="__tr('Start Trigger Subject')" name="start_trigger" required="true" minlength="1" maxlength="255" />
                    <!-- /Start Trigger -->
                </div>
                <!-- form footer -->
                <div class="modal-footer">
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">{{ __tr('Create flow') }}</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __tr('Cancel') }}</button>
                </div>
            </x-lw.form>
            <!--/  Add New Bot Flow Form -->
        </x-lw.modal>
        <!--/ Add New Bot Flow Modal -->
        <!-- Edit Bot Flow Modal -->
        <x-lw.modal id="lwEditBotFlow" :header="__tr('Edit Bot Flow')" :hasForm="true">
            <!--  Edit Bot Flow Form -->
            <x-lw.form id="lwEditBotFlowForm" :action="route('vendor.bot_reply.bot_flow.write.update')"
                :data-callback-params="['modalId' => '#lwEditBotFlow', 'datatableId' => '#lwBotFlowList']"
                data-callback="appFuncs.modelSuccessCallback">
                <!-- form body -->
                <div id="lwEditBotFlowBody" class="lw-form-modal-body"></div>
                <script type="text/template" id="lwEditBotFlowBody-template">

                    <input type="hidden" name="botFlowIdOrUid" value="<%- __tData._uid %>" />
                        <!-- form fields -->
                        <!-- Title -->
           <x-lw.input-field type="text" id="lwTitleEditField" data-form-group-class="" :label="__tr('Title')" value="<%- __tData.title %>" name="title"  required="true"      minlength="1"      maxlength="150"           />
                <!-- /Title -->
                        <!-- Start Trigger -->
           <x-lw.input-field type="text" id="lwStartTriggerEditField" data-form-group-class="" :label="__tr('Start Trigger Subject')" value="<%- __tData.start_trigger %>" name="start_trigger"  required="true"    minlength="1"      maxlength="255"           />
                <!-- /Start Trigger -->
                <div class="form-group pt-3">
                    <input type="checkbox" id="lwEditBotFlowStatus" <%- __tData.status == 1 ? 'checked' : '' %> data-lw-plugin="lwSwitchery" value="1" name="status">
                    <label for="lwEditBotFlowStatus">{{  __tr('Status') }}</label>
                </div>
                     </script>
                <!-- form footer -->
                <div class="modal-footer">
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">{{ __tr('Save changes') }}</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __tr('Cancel') }}</button>
                </div>
            </x-lw.form>
            <!--/  Edit Bot Flow Form -->
        </x-lw.modal>
        <!--/ Edit Bot Flow Modal -->
        <div class="col-xl-12">
            <x-lw.datatable id="lwBotFlowList" :search-placeholder="__tr('Search flows')" :url="route('vendor.bot_reply.bot_flow.read.list')">
                <th data-orderable="true" data-name="title" data-class-name="wj-flow-title">{{ __tr('Title') }}</th>
                <th data-orderable="true" data-name="start_trigger" data-template="#wjFlowTrigger" data-class-name="wj-flow-trigger">{{ __tr('Start Trigger Subject') }}</th>
                <th data-orderable="true" data-name="status">{{ __tr('Status') }}</th>
                <th data-template="#botFlowActionColumnTemplate" data-class-name="wj-flow-cell" name="null">{{ __tr('Actions') }}</th>
            </x-lw.datatable>
        </div>
        <script type="text/template" id="wjFlowTrigger">
            <span class="wj-trigger"><svg class="ji" aria-hidden="true"><use href="#j-zap"/></svg><%- __tData.start_trigger %></span>
        </script>
        <!-- action template -->
        <script type="text/template" id="botFlowActionColumnTemplate">
            <div class="wj-flow-actions">
                @if(hasVendorAccess('manage_bot_replies', 'manage_bot_flow_builder'))
                    <a title="{{  __tr('Flow Builder') }}" class="lw-btn btn btn-sm btn-primary" href="<%= __Utils.apiURL("{{ route('vendor.bot_reply.bot_flow.builder.read.view', [ 'botFlowIdOrUid']) }}", {'botFlowIdOrUid': __tData._uid}) %>"><svg class="ji" aria-hidden="true"><use href="#j-workflow"/></svg> {{  __tr('Flow Builder') }}</a>
                @endif
                @if(hasVendorAccess('manage_bot_replies', 'add_edit_bot_flows'))
                    <a data-pre-callback="appFuncs.clearContainer" title="{{  __tr('Edit') }}" class="lw-btn btn btn-sm btn-default lw-ajax-link-action" data-response-template="#lwEditBotFlowBody" href="<%= __Utils.apiURL("{{ route('vendor.bot_reply.bot_flow.read.update.data', [ 'botFlowIdOrUid']) }}", {'botFlowIdOrUid': __tData._uid}) %>"  data-toggle="modal" data-target="#lwEditBotFlow"><svg class="ji" aria-hidden="true"><use href="#j-pen-line"/></svg> {{  __tr('Edit') }}</a>
                @endif
                @if(hasVendorAccess('manage_bot_replies', 'delete_bot_flows'))
                    <!--  Delete Action -->
                    <a data-method="post" href="<%= __Utils.apiURL("{{ route('vendor.bot_reply.bot_flow.write.delete', [ 'botFlowIdOrUid']) }}", {'botFlowIdOrUid': __tData._uid}) %>" class="btn btn-danger btn-sm lw-ajax-link-action-via-confirm" data-confirm="#lwDeleteBotFlow-template" title="{{ __tr('Delete') }}" data-callback-params="{{ json_encode(['datatableId' => '#lwBotFlowList']) }}" data-callback="appFuncs.modelSuccessCallback"><svg class="ji" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg> {{  __tr('Delete') }}</a>
                @endif
            </div>
        </script>
        <!-- /action template -->

        <!-- Bot Flow delete template -->
        <script type="text/template" id="lwDeleteBotFlow-template">
            <h2>{{ __tr('Delete this flow?') }}</h2>
            <p>{{ __tr('This will remove the flow and its trigger.') }}</p>
    </script>
        <!-- /Bot Flow delete template -->
    </div>
</div>
@endsection()