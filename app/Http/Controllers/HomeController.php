<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SiteSetting;
use App\Models\Experience;
use Illuminate\Support\str;

class HomeController extends Controller
{
    function index(){
        return response()->json('Hello World.');
    }

    function projects(){
        $projects = Project::select('title', 'slug', 'description', 'image', 'project_url', 'technologies')
            ->latest()
            ->get();

         return response()->json([
            'success' => true,
            'message' => 'Portfolio data fetched successfully.',
            'data' =>  $projects], 200);
    }


    function skills(){
        $skills = Skill::select('skills', 'icon', 'short_description', 'category')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();


        return response()->json([
            'success' => true,
            'message' => 'Skill data fetched successfully.',
            'data' =>  $skills], 200);

    }

    function site_setting(){
        $siteSetting = siteSetting::first();

        if (!$siteSetting) {
            return response()->json([
                'success' => false,
                'message' => 'Site settings not found.',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data fetched successfully.',
            'data' =>  [
                'designation'=>[
                    'name' => $siteSetting->name,
                    'headline' => $siteSetting->headline,
                    'short_bio' => $siteSetting->short_bio,
                ],

                'about_details' => $siteSetting->about,

                'contact' => [
                    'email' => $siteSetting->email,
                    'phone' => $siteSetting->phone,
                    'location' => $siteSetting->location,
                ],

                'social_links' => [
                    'github_url' => $siteSetting->github_url,
                    'linkedin_url' => $siteSetting->linkedin_url,
                    'resume' => $siteSetting->resume ? asset('storage/'.$siteSetting->resume) : null,
                ],
            ]
        ], 200);
    }


    public function experiences()
    {
        $experiences = Experience::query()
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('start_date', 'desc')
            ->get()
            ->map(function ($experience) {
                return [
                    'id' => $experience->id,
                    'job_title' => $experience->job_title,
                    'company_name' => $experience->company_name,

                    'start_date' => $experience->start_date
                        ->format('M Y'),

                    'end_date' => $experience->is_current
                        ? 'Present'
                        : $experience->end_date?->format('M Y'),

                    'is_current' => $experience->is_current,

                    'responsibilities' => collect(
                        $experience->responsibilities ?? []
                    )->map(function ($item) {
                        return is_array($item) ? ($item['value'] ?? $item['point'] ?? '') : $item;
                    })->filter()->values(),
                ];
            });

        return response()->json([
            'status' => true,
            'message' => 'Experience retrieved successfully.',
            'data' => $experiences,
        ]);
    }

}
