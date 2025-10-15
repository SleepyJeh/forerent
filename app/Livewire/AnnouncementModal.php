<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Announcement;

class AnnouncementModal extends Component
{
    public $isOpen = false;
    public $modalId;
    public $showButton = true;

    // Form fields
    public $announcementId = null;
    public $title = '';
    public $details = '';

    // UI state
    public $isEditMode = false;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'details' => 'required|string|max:1000',
        ];
    }

    public function mount($modalId = null, $showButton = true)
    {
        $this->modalId = $modalId ?? uniqid('announcement_modal_');
        $this->showButton = $showButton;
    }

    protected function getListeners()
    {
        return [
            "openAnnouncementModal_{$this->modalId}" => 'open',
            "editAnnouncement_{$this->modalId}" => 'openForEdit',
        ];
    }

    public function open()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->isOpen = true;
    }

    public function openForEdit($announcementId, $title = '', $details = '')
    {
        $this->announcementId = $announcementId;
        $this->title = $title;
        $this->details = $details;
        $this->isEditMode = true;
        $this->isOpen = true;
    }

    public function close()
    {
        $this->isOpen = false;
        $this->resetForm();
        $this->resetValidation();
    }

    /*public function save()
    {
        $this->validate();

        if ($this->isEditMode && $this->announcementId) {
            // Update existing announcement
            $announcement = Announcement::find($this->announcementId);
            if ($announcement) {
                $announcement->update([
                    'title' => $this->title,
                    'details' => $this->details,
                ]);
                session()->flash('message', 'Announcement updated successfully.');
            }
        } else {
            // Create new announcement
            Announcement::create([
                'title' => $this->title,
                'details' => $this->details,
            ]);
            session()->flash('message', 'Announcement created successfully.');
        }

        $this->dispatch('announcementSaved');
        $this->close();
    }

    public function delete()
    {
        if ($this->announcementId) {
            $announcement = Announcement::find($this->announcementId);
            if ($announcement) {
                $announcement->delete();
                session()->flash('message', 'Announcement deleted successfully.');
                $this->dispatch('announcementDeleted');
            }
        }

        $this->close();
    }*/

    private function resetForm()
    {
        $this->announcementId = null;
        $this->title = '';
        $this->details = '';
    }

    public function render()
    {
        return view('components.layouts.announcement-modal');
    }
}
