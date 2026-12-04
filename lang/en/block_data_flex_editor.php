<?php
$string['pluginname']    = 'Data Flex Editor';
$string['blocktitle']    = 'Block title';
$string['blocksettings'] = 'Block settings';
$string['dataid']        = 'Database ID';
$string['dataid_help']   = 'Enter the numeric ID from the database module URL (d=XXXX).';
$string['fetchfields']   = 'Fetch fields';
$string['fetchok']       = '{n} field(s) fetched. Assign a role to each field.';
$string['fetcherr']      = 'Failed to fetch fields. Please check the Database ID.';
$string['notconfigured'] = 'Please configure the block (Database ID and field roles).';
$string['openeditor']    = 'Open editor';

$string['role_fixed']   = 'Fixed column (direct edit)';
$string['role_move']    = 'Movable column (drag & drop)';
$string['role_sort']    = 'Initial sort key';
$string['role_seq']     = 'Sequence field (renumber target)';
$string['role_group']   = 'Group field';
$string['role_seqsort'] = 'Sequence sort priority';
$string['role_none']    = 'Not used';

$string['textformat']      = 'Text format';
$string['textformat_help'] = 'Storage format for textarea fields.';
$string['formatplain']     = 'Plain text';
$string['formathtml']      = 'HTML';
$string['formatmoodle']    = 'Moodle auto-format';
$string['minrows']         = 'Textarea minimum rows';
$string['minrows_help']    = 'Minimum rows for textarea inputs in the editor table.';

$string['addrow']      = 'Add row at end';
$string['preview']     = 'Preview changes';
$string['save']        = 'Save';
$string['back']        = '← Back to editor';
$string['renumber']    = 'Renumber on save';
$string['modeinsert']  = 'Insert (push)';
$string['modeswap']    = 'Swap';
$string['modelabel']   = 'D&D mode';
$string['previewtitle'] = 'Preview changes';
$string['changed']     = 'Changed';
$string['deleted']     = 'Deleted';
$string['added']       = 'Added';
$string['nochanges']   = 'No changes detected.';
$string['confirmsave'] = 'Save changes?';
$string['saved']       = 'Saved successfully.';
$string['noentries']   = 'No entries found for this database.';

// settings.php
$string['fieldsettings']  = 'Field role settings';
$string['settings_notice']= 'After saving the dataid, click "Field role settings" on the block to assign roles to each field.';
$string['settings_saved'] = 'Field settings saved.';
$string['back_to_course'] = 'Back to course';
$string['fieldname']      = 'Field name';
$string['fieldtype']      = 'Type';
$string['fieldrole']      = 'Role';
$string['nofields']       = 'No fields found. Please check the dataid.';
$string['invalidinstance'] = 'This block instance does not belong to this course.';
$string['invaliddataid']   = 'The database ID does not match this block\'s configuration, or the database is not in this course.';
$string['invalidentry']    = 'Some entries could not be saved because they do not belong to the user being edited or to this database.';
$string['role_sort_help']      = 'Field used for the initial order when the editor opens. It does not need to be displayed (e.g. a sequence number).';
$string['role_seq_help']       = 'Field that receives 001, 002, ... in overall order when "Renumber" is checked.';
$string['role_group_help']     = 'Field used to group the per-group sequence (read only). Each distinct value is its own group.';
$string['role_groupseq']       = 'Per-group sequence field (renumber target)';
$string['role_groupseq_help']  = 'Field that receives 001, 002, ... within each group when "Renumber" is checked. Requires a group field.';
$string['role_seqsort_help']   = 'Sequence sort key: order used when renumbering. Lower numbers take priority (e.g. date=1, period=2). Leave blank to ignore. Can be combined with the display role.';
$string['section_display']     = 'Display and ordering';
$string['section_special']     = 'Sequence and sort settings';
$string['groupseq_needs_group'] = 'A group field is required to use the per-group sequence field.';
$string['seq_same_field']      = 'The sequence field and the per-group sequence field are the same field.';
$string['renumber_by']  = 'Renumber on save (ordered by {$a})';
$string['renumber_on']  = 'Renumbering: ON (numbers will be updated to the values shown)';
$string['renumber_off'] = 'Renumbering: OFF (numbers will not change)';
$string['showall']      = 'Show all rows (order after saving)';
$string['numchanged']   = 'Number changes only';
$string['newrow']       = 'New';
$string['deletecol']    = 'Delete';

// Proxy editing
$string['data_flex_editor:edit']       = 'Edit own entries in the editor';
$string['data_flex_editor:editothers'] = "Edit other users' entries";
$string['data_flex_editor:manage']     = 'Configure field roles';
$string['selectuser_intro'] = "Choose whose entries to edit. Editing for others requires both this block's \"edit others\" capability and the database's \"manage entries\" capability.";
$string['editmyentries']    = 'Edit my own entries';
$string['editthisuser']     = "Edit this user's data";
$string['entrycount']       = 'Entries';
$string['noowners']         = 'This database has no entries yet.';
$string['otherusers']       = 'Users without entries';
$string['editingfor']       = 'You are editing on behalf of <strong>{$a->fullname} ({$a->username})</strong>.';
$string['editingself']      = 'You are editing your own entries.';
$string['changeuser']       = 'Choose another user';
$string['invaliduser']      = 'The user was not found or is not related to this database/course.';
$string['conflict']         = "This user's data was changed elsewhere after you opened the editor. Your changes were not saved. The latest data has been reloaded; please edit again.";

// Placement on a database page (automatic binding)
$string['dataid_bound']          = 'Automatically bound to this database "{$a->name}" (ID: {$a->id}). When duplicated (e.g. by copying the course), it binds to the copied database automatically.';
$string['settings_notice_bound'] = 'After saving, click "Field role settings" on the block to assign roles to each field.';
$string['back_to_data']          = 'Back to database';
